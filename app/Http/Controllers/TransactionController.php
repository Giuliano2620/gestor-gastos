<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
{
    $transactions = Transaction::with('category')
        ->orderByDesc('date')
        ->get();

    $income = $transactions->where('type', 'income')->sum('amount');
    $expenses = $transactions->where('type', 'expense')->sum('amount');

    return view('transactions.index', [
        'transactions' => $transactions,
        'income' => $income,
        'expenses' => $expenses,
        'balance' => $income - $expenses,
    ]);
}
}
