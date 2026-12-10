<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = $request->user()
            ->transactions()
            ->with('category')
            ->orderByDesc('date')
            ->get();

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
        $request->user()
            ->transactions()
            ->create($this->validateTransaction($request));

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Movimiento guardado.');
    }

    public function edit(Request $request, Transaction $transaction)
    {
        $this->ensureOwner($request, $transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->ensureOwner($request, $transaction);

        $transaction->update($this->validateTransaction($request));

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Movimiento actualizado.');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        $this->ensureOwner($request, $transaction);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Movimiento eliminado.');
    }

    private function ensureOwner(Request $request, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);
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