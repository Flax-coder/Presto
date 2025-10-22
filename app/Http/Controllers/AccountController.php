<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function login()
    {
        return view('homepage');
    }

    public function register()
    {
        return view('homepage');
    }
}
