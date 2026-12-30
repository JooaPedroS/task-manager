<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;

Route::get('/', [HomeController::class,'index'])->name('home');

Route::prefix('register')
    ->controller(RegisterController::class)
    ->group(function () {
        Route::get('/', 'index')->name('register');
        Route::post('/', 'store')->name('register.store');
    });