@extends('layouts.app', ['title' => 'Plantas'])

@section('content')
    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-green-600">Loja de Plantas</p>
        <h1 class="mt-2 text-3xl font-bold text-green-950">As nossas plantas</h1>
        <p class="mt-2 text-gray-600">Escolha uma planta para trazer mais vida ao seu espaço.</p>
    </div>

    @if ($destaque)
        <div class="mb-8">
            <h2 class="text-xl font-bold text-green-800 mb-4">Destaque</h2>
            <article class="rounded-xl bg-white shadow-lg border-2 border-green-400 ring-2 ring-green-200 overflow-hidden relative h-96 md:h-80 flex flex-col md:flex-row">
                <!-- Badge "DESTAQUE" -->
                <div class="absolute top-4 right-4 z-10">
                    <span class="bg-green-700 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-lg">
                        Destaque
                    </span>
                </div>
                <!-- Imagem à esquerda (clicável) - altura fixa -->
                <div class="relative bg-green-50 w-full md:w-64 md:flex-shrink-0 h-full md:h-full">
                    <a href="{{ route('plantas.show', $destaque) }}" class="block h-full">
                        <img src="{{ $destaque->imagem_url }}" alt="{{ $destaque->nome }}" class="w-full h-full object-contain transition-transform duration-300 hover:scale-102">
                    </a>
                </div>
                <!-- Informação à direita - preenche espaço restante -->
                <div class="p-5 flex flex-col justify-between w-full md:flex-1 h-full overflow-hidden">
                    <div class="overflow-hidden">
                        <p class="text-sm font-semibold uppercase tracking-wide text-green-600">{{ $destaque->categoria->nome }}</p>
                        <a href="{{ route('plantas.show', $destaque) }}" class="block">
                            <h3 class="mt-1 text-xl font-bold text-green-950 hover:text-green-700 transition-colors truncate">{{ $destaque->nome }}</h3>
                        </a>
                        <p class="mt-2 text-sm text-gray-600 line-clamp-3">{{ $destaque->descricao }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between flex-shrink-0">
                        <p class="text-2xl font-bold text-green-800">{{ number_format((float) $destaque->preco, 2, ',', '.') }} €</p>
                        <a href="{{ route('plantas.show', $destaque) }}"
                           class="rounded-lg bg-green-700 px-4 py-2 font-semibold text-white hover:bg-green-800 transition-colors shadow-md hover:shadow-lg flex-shrink-0">
                            Ver detalhes
                        </a>
                    </div>
                </div>
            </article>
        </div>
    @endif

    <form method="GET" action="{{ route('plantas.index') }}" class="mb-8 grid gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-green-100 md:grid-cols-4">
        <div class="md:col-span-2">
            <label for="pesquisa" class="text-sm font-medium text-gray-700">Pesquisar</label>
            <input id="pesquisa" name="pesquisa" type="search" value="{{ request('pesquisa') }}" placeholder="Nome da planta..." class="mt-1 w-full rounded-lg border-gray-300">
        </div>

        <div>
            <label for="categoria_id" class="text-sm font-medium text-gray-700">Categoria</label>
            <select id="categoria_id" name="categoria_id" class="mt-1 w-full rounded-lg border-gray-300">
                <option value="">Todas</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected((string) request('categoria_id') === (string) $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="ordenar" class="text-sm font-medium text-gray-700">Ordenar</label>
            <select id="ordenar" name="ordenar" class="mt-1 w-full rounded-lg border-gray-300">
                <option value="nome_asc" @selected($ordenacaoSelecionada === 'nome_asc')>Nome A-Z</option>
                <option value="nome_desc" @selected($ordenacaoSelecionada === 'nome_desc')>Nome Z-A</option>
                <option value="preco_asc" @selected($ordenacaoSelecionada === 'preco_asc')>Preço menor</option>
                <option value="preco_desc" @selected($ordenacaoSelecionada === 'preco_desc')>Preço maior</option>
            </select>
        </div>

        <div class="md:col-span-4">
            <button type="submit" class="rounded-lg bg-green-700 px-5 py-2 font-semibold text-white hover:bg-green-800">
                Aplicar filtros
            </button>
            <a href="{{ route('plantas.index') }}" class="ml-3 text-sm font-semibold text-green-700 hover:text-green-900">Limpar</a>
        </div>
    </form>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($plantas as $planta)
            <article class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-green-100 group">
                <a href="{{ route('plantas.show', $planta) }}" class="block">
                    <img src="{{ $planta->imagem_url }}" alt="{{ $planta->nome }}" class="h-44 w-full object-cover transition-transform duration-300 group-hover:scale-105">
                </a>
                <div class="p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-green-600">{{ $planta->categoria->nome }}</p>
                    <a href="{{ route('plantas.show', $planta) }}" class="block">
                        <h2 class="mt-2 text-lg font-semibold text-gray-900 hover:text-green-700 transition-colors">{{ $planta->nome }}</h2>
                    </a>
                    <p class="mt-2 text-sm text-gray-600">{{ $planta->descricao }}</p>
                    <p class="mt-4 font-bold text-green-800">{{ number_format((float) $planta->preco, 2, ',', '.') }} €</p>
                    <a href="{{ route('plantas.show', $planta) }}" class="mt-4 inline-block text-sm font-semibold text-green-700 hover:text-green-900">
                        Ver detalhes →
                    </a>
                </div>
            </article>
        @empty
            <p class="text-gray-600">Ainda não existem plantas disponíveis.</p>
        @endforelse
    </div>
@endsection
