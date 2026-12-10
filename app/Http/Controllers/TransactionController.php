<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

use App\Models\Category;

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

public function create()
{
    return view('transactions.create', [
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function store(Request $request)
{
    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'description' => ['required', 'string', 'max:255'],
        'amount'      => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
        'type'        => ['required', 'in:income,expense'],
        'date'        => ['required', 'date'],
    ]);

    Transaction::create($validated);

    return redirect()
        ->route('transactions.index')
        ->with('success', 'Movimiento guardado.');
}
}
