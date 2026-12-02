@extends('layouts.app', ['title' => 'Checkout - '.$planta->nome])

@section('content')
    <a href="{{ route('plantas.show', $planta) }}" class="text-sm font-semibold text-green-700 hover:text-green-900 mb-4 inline-block">← Voltar à planta</a>

    <div class="max-w-2xl mx-auto">
        @if (session('sucesso'))
            <div class="mb-4 rounded-lg bg-green-100 border-2 border-green-500 p-4 text-green-900">
                ✅ {{ session('sucesso') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 border-2 border-red-500 p-4 text-red-900">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <article class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-green-100">
            <div class="flex gap-6 md:flex-row">
                <img src="{{ $planta->imagem_url }}" alt="{{ $planta->nome }}" class="h-48 w-full md:h-64 md:w-64 rounded-lg object-cover flex-shrink-0">

                <div class="flex-1">
                    <p class="text-sm font-semibold uppercase tracking-wide text-green-600">{{ $planta->categoria->nome }}</p>
                    <h1 class="mt-2 text-2xl font-bold text-green-950">{{ $planta->nome }}</h1>
                    <p class="mt-2 italic text-gray-500">{{ $planta->nome_cientifico }}</p>

                    <p class="mt-4 text-2xl font-bold text-green-800">{{ number_format((float) $planta->preco, 2, ',', '.') }} €</p>
                    <p class="mt-2 text-sm text-gray-600">Stock disponível: {{ $planta->stock }}</p>

                    <form method="POST" action="{{ route('checkout.create', $planta) }}" class="mt-6">
                        @csrf
                        <div class="mb-4">
                            <label for="quantidade" class="block text-sm font-medium text-gray-700 mb-1">Quantidade</label>
                            <input type="number" id="quantidade" name="quantidade" value="1" min="1" max="{{ $planta->stock }}"
                                   class="w-24 rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                                   required>
                        </div>

                        <div class="space-y-4 border-t border-green-100 pt-4">
                            <h3 class="text-lg font-semibold text-gray-900">Dados de faturação</h3>

                            <div>
                                <label for="nome" class="block text-sm font-medium text-gray-700 mb-1">Nome completo</label>
                                <input type="text" id="nome" name="nome" value="{{ old('nome', auth()->user()->name ?? '') }}"
                                       class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500" required>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                                       class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500" required>
                            </div>

                            <div>
                                <label for="morada" class="block text-sm font-medium text-gray-700 mb-1">Morada</label>
                                <textarea id="morada" name="morada" rows="3"
                                          class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500" required></textarea>
                            </div>

                            <div>
                                <label for="codigo_postal" class="block text-sm font-medium text-gray-700 mb-1">Código postal</label>
                                <input type="text" id="codigo_postal" name="codigo_postal"
                                       class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500" required>
                            </div>

                            <div>
                                <label for="telefone" class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                                <input type="tel" id="telefone" name="telefone"
                                       class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500" required>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-green-100 pt-4">
                            <div class="flex justify-between text-lg font-semibold text-green-800">
                                <span>Total</span>
                                <span>{{ number_format((float) $planta->preco, 2, ',', '.') }} €</span>
                            </div>
                        </div>

                        <button type="submit" class="mt-6 w-full rounded-lg bg-green-700 py-3 px-6 text-center font-semibold text-white hover:bg-green-800 transition-colors">
                            Confirmar encomenda
                        </button>
                    </form>
                </div>
            </div>
        </article>
    </div>
@endsection