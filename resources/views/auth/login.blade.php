@extends('layouts.app')

@section('title', 'Ingresar')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="mb-6 text-2xl font-bold">Ingresar</h1>

        <form method="POST" action="{{ route('login.store') }}"
              class="space-y-5 rounded-xl bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email"
                      class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Contraseña</label>
                <input type="password" name="password" id="password" autocomplete="current-password"
                      class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Recordarme
            </label>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                Ingresar
            </button>

            <p class="text-center text-sm text-slate-500">
                ¿No tenés cuenta?
                <a href="{{ route('register') }}" class="text-emerald-600 hover:underline">Registrate</a>
            </p>
        </form>
    </div>
@endsection