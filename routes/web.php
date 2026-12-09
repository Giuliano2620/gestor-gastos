<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TransactionController;

Route::get('/movimientos', [TransactionController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return view('hola', ['nombre' => 'Giuliano']);
});