<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthViewController;
use App\Http\Controllers\Web\TaskViewController;

Route::get('/', fn () => redirect('/login'));

Route::controller( AuthViewController::class )->group(function () {

    Route::get('/login', 'login');
    Route::get('/register', 'register');
});

Route::get('/tasks', [TaskViewController::class, 'index']);