@extends('layouts.guest')

@section('content')
<div class="w-full sm:max-w-md">
    <div class="text-center mb-8">
        <a href="{{ route('plantas.index') }}" class="inline-block">
            <x-application-logo class="w-16 h-16 fill-current text-green-600 mx-auto" />
        </a>
        <h1 class="mt-4 text-2xl font-bold text-green-800">Entrar na conta</h1>
        <p class="mt-2 text-gray-600">Aceda à sua área pessoal</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Palavra-passe -->
        <div>
            <x-input-label for="password" value="Palavra-passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            @if (Route::has('password.request'))
                <div class="mt-3">
                    <a class="text-sm text-green-600 hover:text-green-800 underline" href="{{ route('password.request') }}">
                        Esqueceu-se da palavra-passe?
                    </a>
                </div>
            @endif
        </div>

        <!-- Lembrar sessão -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500" name="remember">
            <label for="remember_me" class="ml-2 text-sm text-gray-600">Lembrar-me</label>
        </div>

        <div class="flex items-center justify-between">
            <a class="text-sm text-green-600 hover:text-green-800 underline" href="{{ route('register') }}">
                Ainda não tem conta? Registar
            </a>

            <x-primary-button class="w-full sm:w-auto">
                Entrar
            </x-primary-button>
        </div>
    </form>
</div>
@endsection