@extends('layouts.app')

@section('title', 'Mis movimientos')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Mis movimientos</h1>
        <a href="{{ route('transactions.create') }}"
        class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            + Nuevo movimiento
        </a>
    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Ingresos</p>
            <p class="text-2xl font-bold text-emerald-600">${{ number_format($income, 2, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Gastos</p>
            <p class="text-2xl font-bold text-rose-600">${{ number_format($expenses, 2, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Balance</p>
            <p class="text-2xl font-bold {{ $balance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                ${{ number_format($balance, 2, ',', '.') }}
            </p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">Fecha</th>
                    <th class="px-4 py-3 font-medium">Descripción</th>
                    <th class="px-4 py-3 font-medium">Categoría</th>
                    <th class="px-4 py-3 font-medium text-right">Monto</th>
                    <th class="px-4 py-3 font-medium text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($transactions as $t)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">{{ $t->date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $t->description }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-xs">{{ $t->category->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold {{ $t->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $t->type === 'income' ? '+' : '-' }}${{ number_format($t->amount, 2, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('transactions.edit', $t) }}" class="text-sky-600 hover:underline">Editar</a>

                            <form method="POST" action="{{ route('transactions.destroy', $t) }}" class="ml-3 inline"
                                onsubmit="return confirm('¿Borrar este movimiento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            Todavía no hay movimientos.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection