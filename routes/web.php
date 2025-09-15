<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/post/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::middleware('auth')->group(function () {
    Route::get('/post/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/post', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/post/{post}/edit', [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/post/{post}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('/post/{post}', [BlogController::class, 'destroy'])->name('blog.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register.submit');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.submit');
});
