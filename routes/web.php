<?php

use App\Http\Controllers\RegistrationController;

Route::get('/', [RegistrationController::class, 'index'])->name('home');
Route::get('/register', [RegistrationController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegistrationController::class, 'submitForm'])->name('register.submit');

