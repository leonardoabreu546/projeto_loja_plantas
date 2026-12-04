@extends('layouts.app', ['title' => 'Categorias'])

@section('content')
    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-green-600">Organização</p>
        <h1 class="mt-2 text-3xl font-bold text-green-950">Categorias de plantas</h1>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        @forelse ($categorias as $categoria)
            <article class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-green-100 group">
                <a href="{{ route('categorias.show', $categoria) }}" class="block">
                    <img src="{{ $categoria->imagem_url ?? 'https://placehold.co/400x300?text=' . urlencode($categoria->nome) }}" alt="{{ $categoria->nome }}" class="h-48 w-full object-cover rounded-lg mb-4 transition-transform duration-300 group-hover:scale-105">
                </a>
                <h2 class="mt-4 text-xl font-semibold text-gray-900">
                    <a href="{{ route('categorias.show', $categoria) }}" class="hover:text-green-700 transition-colors">{{ $categoria->nome }}</a>
                </h2>
                <p class="mt-3 text-gray-600">{{ $categoria->descricao }}</p>
                <p class="mt-5 text-sm font-medium text-green-700">
                    {{ $categoria->plantas_count }} {{ $categoria->plantas_count === 1 ? 'planta' : 'plantas' }}
                </p>
                <a href="{{ route('categorias.show', $categoria) }}" class="mt-4 inline-block text-sm font-semibold text-green-700 hover:text-green-900">
                    Ver categoria →
                </a>
            </article>
        @empty
            <p class="text-gray-600">Ainda não existem categorias disponíveis.</p>
        @endforelse
    </div>
@endsection
