<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatriceController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}',[CalculatriceController::class,"somme"]);