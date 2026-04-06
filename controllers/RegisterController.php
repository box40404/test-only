<?php

namespace App\Controllers;

use App\Models\User;
use Core\Auth;


class RegisterController extends BaseController
{
    public function register(array $request)
    {
        $fields = ['login', 'phone', 'email', 'password', 'password_confirmation'];
        $data = [];

        foreach($fields as $field) {
            $value = trim($request[$field] ?? '');

            if (empty($value)) {
                $this->flash(['error' => "Заполните все обязательные поля", 'errored_field' => $field]);
                return $this->redirect('/register', );
            }

            $data[$field] = $value;
        }

        if ($data['password'] !== $data['password_confirmation']) {
            $this->flash([
                'error' => "Пароли должны совпадать",
                'login' => $data['login'],
                'phone' => $data['phone'],
                'email' => $data['email']
            ]);
            return $this->redirect('/register');
        }

        $user = new User($this->db);
        $success = $user->save($data);
        
        if (!$success) {
            $e = $user->getException();

            if (!empty($e) and $e->getCode() == 23000) {
                $errorMsg = $e->getMessage();
                $erroredField = substr($errorMsg, strrpos($errorMsg, '.') + 1, -1);
                
                $outputMessage = match ($erroredField) {
                    'login' => 'Такое имя уже существует',
                    'email' => 'Такая почта уже существует',
                    'phone' => 'Такой телефон уже существует'
                };

                $this->flash([
                    'error' => $outputMessage,
                    'login' => $data['login'],
                    'phone' => $data['phone'],
                    'email' => $data['email']
                ]);
                return $this->redirect('/register');
            }
            error_log($e, 3, __DIR__ . '/../logs/errors.log');

            $this->flash(['error' => 'Что то пошло не так']);
            return $this->redirect('/register');
        }

        $forbidden = ['password', 'password_confirmation'];
        $extraData = array_diff_key($data, array_flip($forbidden));

        Auth::login($user->getLastInsertId(), $extraData);

        return $this->redirect('/');
    }

    public function show()
    {
        return $this->render('auth/register');
    }
}