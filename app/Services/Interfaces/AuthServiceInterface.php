<?php


namespace App\Services\Interfaces;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;

interface AuthServiceInterface
{
    public function login(LoginRequest $request);

    public function logout(Request $request);

    public function register(RegisterRequest $request);
}