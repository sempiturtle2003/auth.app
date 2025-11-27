<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;
Route::get('/', function () {
    return view('home'); 
});


Route::get('register', [RegistrationController::class, 'showForm'])->name('register');


Route::post('register', [RegistrationController::class, 'processForm'])->name('register.process');

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');





