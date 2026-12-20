<?php

use App\Http\Controllers\RedisDemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/redis-demo', RedisDemoController::class);
