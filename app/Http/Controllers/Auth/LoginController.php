<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;


class LoginController extends Controller
{
    // Show the login form (GET)
    public function showLoginForm()
    {
        return view('login'); // make sure login.blade.php exists
    }
}
