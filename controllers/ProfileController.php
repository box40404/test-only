<?php

namespace App\Controllers;

use Core\Auth;

class ProfileController extends BaseController
{
    public function index()
    {
        $userData = Auth::user();

        return $this->render('index', ['user' => $userData]);
    }
}