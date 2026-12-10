@extends('layouts.app')

@section('title', 'Nuevo movimiento')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Nuevo movimiento</h1>

    <form method="POST" action="{{ route('transactions.store') }}"
        class="space-y-5 rounded-xl bg-white p-6 shadow-sm">
        @csrf

        @include('transactions._form')

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                Guardar
            </button>
            <a href="{{ route('transactions.index') }}" class="text-sm text-slate-500 hover:underline">Cancelar</a>
        </div>
    </form>
@endsection