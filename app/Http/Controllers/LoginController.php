<?php

namespace App\Http\Controllers;

class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function authenticate()
    {
        return view('login');
    }
}
