<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('home');
});

Route::get('/public', function () {
    return view('public');
})->name('guestbook.public');

Route::get('/internal', [TamuController::class, 'internalGuestbook'])->name('guestbook.internal');

// --- Authentication Routes (Login/Logout) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'handleLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/internal/create', [TamuController::class, 'createInternal'])->name('tamu.create_internal');


Route::resource('tamu', TamuController::class);