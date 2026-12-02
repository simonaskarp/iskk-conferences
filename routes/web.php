<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('conferences.index');
});

Route::resource('conferences', 'App\Http\Controllers\ConferencesController');
