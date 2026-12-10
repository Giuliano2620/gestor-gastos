<?php

namespace App\Http\Controllers;

use App\Models\Category;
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

        $rows = $transactions->map(fn ($t) => [
    'id' => $t->id,
    'date' => $t->date->format('d/m/Y'),
    'description' => $t->description,
    'category' => $t->category->name,
    'type' => $t->type,
    'amount' => (float) $t->amount,
    'editUrl' => route('transactions.edit', $t),
    'deleteUrl' => route('transactions.destroy', $t),
])->values();

        return view('transactions.index', [
            'transactions' => $transactions,
            'income' => $income,
            'expenses' => $expenses,
            'balance' => $income - $expenses,
            'rows' => $rows,
        ]);
    }

    public function create()
    {
        return view('transactions.create', [
            'transaction' => new Transaction(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Transaction::create($this->validateTransaction($request));

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Movimiento guardado.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->update($this->validateTransaction($request));

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Movimiento actualizado.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Movimiento eliminado.');
    }

    private function validateTransaction(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:255'],
            'amount'      => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'type'        => ['required', 'in:income,expense'],
            'date'        => ['required', 'date'],
        ]);
    }
}