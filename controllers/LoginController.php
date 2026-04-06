<?php

namespace App\Controllers;

use App\Models\User;
use Core\Auth;

class LoginController extends BaseController
{
    public function login(array $request)
    {
        $phoneOrEmail = trim($request['phone_or_email'] ?? '');
        $password = trim($request['password'] ?? '');
        $captchaToken = trim($request['smart-token'] ?? '');

        if (empty($phoneOrEmail) or empty($password)) {
            $this->flash(['error' => "Заполните все обязательные поля"]);
            return $this->redirect('/login');
        }

        if (empty($captchaToken) or !$this->check_captcha($captchaToken)) {
            $this->flash(['error' => "Капча не пройдена"]);
            return $this->redirect('/login');
        }

        $user = new User($this->db)->verify($phoneOrEmail, $password);

        if (!$user) {
            $this->flash(['error' => 'Неверные данные для входа']);
            return $this->redirect('/login');
        }

        $forbidden = ['id', 'password'];
        $userData = array_diff_key($user, array_flip($forbidden));

        Auth::login($user['id'], $userData);

        return $this->redirect('/');
    }

    private function check_captcha($token) {
        define('SMARTCAPTCHA_SERVER_KEY', $_ENV['SMARTCAPTCHA_SERVER_KEY']);

        $ch = curl_init();
        $args = http_build_query([
            "secret" => SMARTCAPTCHA_SERVER_KEY,
            "token" => $token,
            "ip" => $_SERVER['REMOTE_ADDR'],
        ]);
        curl_setopt($ch, CURLOPT_URL, "https://smartcaptcha.yandexcloud.net/validate?$args");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 1);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // Для проверки на localhost

        $server_output = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode !== 200) {
            error_log("Allow access due to an error: code=$httpcode; message=$server_output\n", 3, __DIR__ . '/../logs/errors.log');
            return true;
        }
        $resp = json_decode($server_output);
        return $resp->status === "ok";
    }

    public function show()
    {
        return $this->render('auth/login');
    }
}