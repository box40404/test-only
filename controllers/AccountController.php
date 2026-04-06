<?php

namespace App\Controllers;

use App\Models\User;
use Core\Auth;

class AccountController extends BaseController
{
    public function changeInfo($request)
    {
        $dataToUpdate = [];

        foreach($request as $field => $value) {
            $value = trim($value ?? '');
            if (!empty($value)) {
                $dataToUpdate[$field] = $value;
            }
        }

        if (empty($dataToUpdate)) {
            return $this->redirect('/');
        }

        $userId = Auth::userId();

        $user = new User($this->db);

        $success = $user->update($userId, $dataToUpdate);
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

                $this->flash(['error' => $outputMessage]);
                return $this->redirect('/');
            }
            error_log($e, 3, __DIR__ . '/../logs/errors.log');

            $this->flash(['error' => 'Что то пошло не так']);
            return $this->redirect('/');
        }

        Auth::refresh($this->db);

        $this->flash(['message' => 'Данные обновлены']);
        return $this->redirect('/');
    }

    public function changePassword($request)
    {
        $requiredFields = ['current_password', 'new_password', 'password_confirmation'];
        $validData = [];

        foreach($requiredFields as $field) {
            $value = trim($request[$field] ?? '');

            if (empty($value)) {
                $this->flash(['error' => "Заполните все обязательные поля", 'errored_field' => $field]);
                return $this->redirect('/');
            }

            $validData[$field] = $value;
        }

        $userModel = new User($this->db);

        $userId = Auth::userId();
        $userPassword = $userModel->find($userId)['password'];

        if (!password_verify($validData['current_password'], $userPassword)) {
            $this->flash(['error' => 'Неверный пароль']);
            return $this->redirect('/');
        }
        
        if ($validData['new_password'] !== $validData['password_confirmation']) {
            $this->flash(['error' => "Пароли должны совпадать"]);
            return $this->redirect('/');
        }            

        $success = $userModel->updatePassword($userId, $validData['new_password']);
        if (!$success) {
            $this->flash(['error' => 'Что то пошло не так']);
            return $this->redirect('/');
        }

        $this->flash(['message' => 'Пароль обновлен']);
        return $this->redirect('/');
    }
}