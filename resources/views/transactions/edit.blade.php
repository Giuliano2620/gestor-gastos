@extends('layouts.app')

@section('title', 'Editar movimiento')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Editar movimiento</h1>

    <form method="POST" action="{{ route('transactions.update', $transaction) }}"
        class="space-y-5 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        @include('transactions._form')

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                Actualizar
            </button>
            <a href="{{ route('transactions.index') }}" class="text-sm text-slate-500 hover:underline">Cancelar</a>
        </div>
    </form>
@endsection