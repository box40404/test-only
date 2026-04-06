<?php

namespace App\Controllers;

use Core\Auth;

class LogoutController extends BaseController
{
    public function logout()
    {
        Auth::logout();

        return $this->redirect('/login');
    }
}