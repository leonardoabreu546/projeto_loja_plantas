@extends('layouts.app', ['title' => 'Minhas Encomendas'])

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-green-600">A minha conta</p>
            <h1 class="mt-2 text-3xl font-bold text-green-950">As minhas encomendas</h1>
        </div>
        <a href="{{ route('plantas.index') }}" class="rounded-lg bg-green-700 px-5 py-2 font-semibold text-white hover:bg-green-800">Continuar a comprar</a>
    </div>

    @if (session('sucesso'))
        <div class="mb-4 rounded-lg bg-green-100 border-2 border-green-500 p-4 text-green-900">
            ✅ {{ session('sucesso') }}
        </div>
    @endif

    @if ($encomendas->isEmpty())
        <div class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-green-100 text-center">
            <p class="text-gray-600 mb-4">Ainda não fez nenhuma encomenda.</p>
            <a href="{{ route('plantas.index') }}" class="inline-block rounded-lg bg-green-700 px-5 py-2 font-semibold text-white hover:bg-green-800">
                Ver plantas
            </a>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-green-100">
            <table class="w-full divide-y divide-green-100">
                <thead class="bg-green-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-green-700">Encomenda</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-green-700">Data</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-green-700">Itens</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-green-700">Total</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wide text-green-700">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-green-700">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-green-100">
                    @foreach ($encomendas as $encomenda)
                        <tr class="hover:bg-green-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $encomenda->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $encomenda->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $encomenda->plantas->sum('pivot.quantidade') }} item(s)
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium text-green-800 whitespace-nowrap">
                                {{ number_format((float) $encomenda->total, 2, ',', '.') }} €
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'pendente' => 'bg-yellow-100 text-yellow-800',
                                        'confirmada' => 'bg-green-100 text-green-800',
                                        'enviada' => 'bg-blue-100 text-blue-800',
                                        'entregue' => 'bg-gray-100 text-gray-800',
                                        'cancelada' => 'bg-red-100 text-red-800',
                                    ];
                                    $statusClass = $statusClasses[$encomenda->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                    {{ ucfirst($encomenda->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 align-middle whitespace-nowrap text-right">
                                <a href="#" class="text-sm font-semibold text-green-700 hover:text-green-900">Ver detalhes</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $encomendas->links() }}
        </div>
    @endif
@endsection