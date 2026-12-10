<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TransactionController;

Route::get('/movimientos', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/movimientos/crear', [TransactionController::class, 'create'])->name('transactions.create');
Route::get('/movimientos/{transaction}/editar', [TransactionController::class, 'edit'])->name('transactions.edit');
Route::put('/movimientos/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
Route::delete('/movimientos/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
Route::post('/movimientos', [TransactionController::class, 'store'])->name('transactions.store');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return view('hola', ['nombre' => 'Giuliano']);
});