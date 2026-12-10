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

    <div id="transactions-app"
        data-transactions="{{ json_encode($rows) }}"
        data-csrf="{{ csrf_token() }}"></div>
@endsection