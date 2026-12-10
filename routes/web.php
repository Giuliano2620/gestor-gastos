<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/movimientos');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [RegisterController::class, 'create'])->name('register');
    Route::post('/registro', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/movimientos', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/movimientos/crear', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/movimientos', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/movimientos/{transaction}/editar', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/movimientos/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/movimientos/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
});