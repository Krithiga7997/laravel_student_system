<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\HodAuthController;
use App\Http\Controllers\HodController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student/register', [StudentAuthController::class, 'registerForm']);
Route::post('/student/register', [StudentAuthController::class, 'register']);

Route::get('/student/login', [StudentController::class, 'loginForm']);
Route::post('/student/login', [StudentController::class, 'login']);

Route::get('/hod/login', [HodAuthController::class, 'loginForm']);
Route::post('/hod/login', [HodAuthController::class, 'login']);

Route::get('/hod/dashboard', [HodController::class, 'index']);
Route::post('/hod/approve/{id}', [HodController::class, 'approve']);

Route::get('/student/dashboard', [StudentController::class, 'dashboard']);

Route::get('/student/logout', function () {
    auth()->guard('student')->logout();
    return redirect('/student/login');
});

Route::get('/hod/logout', function () {
    auth()->guard('hod')->logout();
    return redirect('/hod/login');
});

