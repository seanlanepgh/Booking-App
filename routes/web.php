<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Models\Client;

Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');

Route::get('/dashboard', function () {
    $clients = Client::all(); // fetch all clients
    return view('dashboard', compact('clients')); // pass to view
})->name('dashboard');





