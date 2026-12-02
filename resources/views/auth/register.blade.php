@extends('layouts.guest')

@section('content')
<div class="w-full sm:max-w-md">
    <div class="text-center mb-8">
        <a href="{{ route('plantas.index') }}" class="inline-block">
            <x-application-logo class="w-16 h-16 fill-current text-green-600 mx-auto" />
        </a>
        <h1 class="mt-4 text-2xl font-bold text-green-800">Criar conta</h1>
        <p class="mt-2 text-gray-600">Registe-se para comprar e gerir encomendas</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Nome -->
        <div>
            <x-input-label for="name" value="Nome" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Palavra-passe -->
        <div>
            <x-input-label for="password" value="Palavra-passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <p class="mt-1 text-xs text-gray-500">Mínimo 8 caracteres</p>
        </div>

        <!-- Confirmar palavra-passe -->
        <div>
            <x-input-label for="password_confirmation" value="Confirmar palavra-passe" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <a class="text-sm text-green-600 hover:text-green-800 underline" href="{{ route('login') }}">
                Já tem uma conta? Entrar
            </a>

            <x-primary-button class="w-full sm:w-auto">
                Registar
            </x-primary-button>
        </div>
    </form>
</div>
@endsection