<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\SommeController;

Route::get('/somme/{x}/{y}', [SommeController::class, 'index']);