<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Login;
use Illuminate\Support\Facades\Broadcast;

Route::get('/', [Login::class, 'index'])->name('home');
Route::post('/login-submit', [Login::class, 'authenticate'])->name('login.submit');
Route::get('/dashboard', [Login::class, 'dashboard'])->name('dashboard');

Broadcast::channel('orders.dashboard', function ($user) {
    // Allow authenticated staff/admins to listen to live order updates
    return $user !== null;
});


require __DIR__.'/settings.php';
