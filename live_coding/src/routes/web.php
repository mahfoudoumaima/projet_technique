<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\CalculatriceController;

Route::get('/somme', [CalculatriceController::class, 'index']);
