@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="mb-6 text-2xl font-bold">Crear cuenta</h1>

        <form method="POST" action="{{ route('register.store') }}"
              class="space-y-5 rounded-xl bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nombre</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" autocomplete="name"
                      class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email"
                      class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Contraseña</label>
                <input type="password" name="password" id="password" autocomplete="new-password"
                      class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Repetir contraseña</label>
                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                      class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                Crear cuenta
            </button>

            <p class="text-center text-sm text-slate-500">
                ¿Ya tenés cuenta?
                <a href="{{ route('login') }}" class="text-emerald-600 hover:underline">Ingresá</a>
            </p>
        </form>
    </div>
@endsection