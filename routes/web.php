<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ConferencesController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('conferences.index');
});

Route::resource('conferences', ConferencesController::class)->middleware('auth')->except(['index', 'show']);
Route::resource('conferences', ConferencesController::class)->only(['index', 'show']);

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login.form');
    Route::post('login', [LoginController::class, 'login'])->name('login');
});

Route::post('logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
