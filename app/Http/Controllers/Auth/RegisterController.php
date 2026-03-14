<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class RegisterController extends Controller
{
    // Show the registration form (GET)
    public function showRegistrationForm()
    {
        return view('register');
    }
}
