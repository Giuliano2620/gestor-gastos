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

    <div id="transactions-app"
    data-transactions="{{ json_encode($rows) }}"
    data-csrf="{{ csrf_token() }}"></div>
@endsection