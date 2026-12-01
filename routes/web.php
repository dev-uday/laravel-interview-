<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Login;

Route::get('/', [Login::class, 'index'])->name('home');
Route::post('/login-submit', [Login::class, 'authenticate'])->name('login.submit');
Route::get('/dashboard', [Login::class, 'dashboard'])->name('dashboard');

require __DIR__.'/settings.php';
