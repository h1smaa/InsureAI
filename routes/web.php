<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ConsultantController;
use App\Http\Controllers\InsuranceController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'account.form', ['mode' => 'register'])->name('register');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:10,1');
    Route::view('/login', 'account.form', ['mode' => 'login'])->name('login');
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function () {
    Route::get('/calculator', [InsuranceController::class, 'calculator'])->name('calculator');
    Route::post('/calculator', [InsuranceController::class, 'quote']);
    Route::get('/consultant', [ConsultantController::class, 'index'])->name('consultant');
    Route::post('/consultant', [ConsultantController::class, 'send'])->name('consultant.send');
    Route::delete('/consultant', [ConsultantController::class, 'clear'])->name('consultant.clear');
    Route::get('/dashboard', [InsuranceController::class, 'dashboard'])->name('dashboard');
    Route::post('/applications', [InsuranceController::class, 'store'])->name('applications.store');
    Route::view('/profile', 'account.form', ['mode' => 'profile'])->name('profile');
    Route::patch('/profile', [AccountController::class, 'profile']);
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
});
