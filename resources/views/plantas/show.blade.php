@extends('layouts.app', ['title' => $planta->nome])

@section('content')
    <a href="{{ route('plantas.index') }}" class="text-sm font-semibold text-green-700 hover:text-green-900">← Voltar às plantas</a>

    <article class="mt-6 grid gap-8 overflow-hidden rounded-xl bg-white p-6 shadow-sm ring-1 ring-green-100 md:grid-cols-2 md:p-8">
        <img src="{{ $planta->imagem_url }}" alt="{{ $planta->nome }}" class="h-full min-h-72 w-full rounded-lg object-cover">

        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-green-600">{{ $planta->categoria->nome }}</p>
            <h1 class="mt-2 text-3xl font-bold text-green-950">{{ $planta->nome }}</h1>
            <p class="mt-2 italic text-gray-500">{{ $planta->nome_cientifico }}</p>
            <p class="mt-6 leading-7 text-gray-700">{{ $planta->descricao }}</p>
            <p class="mt-6 text-2xl font-bold text-green-800">{{ number_format((float) $planta->preco, 2, ',', '.') }} €</p>
            <p class="mt-2 text-sm text-gray-600">Stock disponível: <span id="stock-value">{{ $planta->stock }}</span></p>

            @unless(auth()->check() && auth()->user()->is_admin)
                <div class="mt-6 flex gap-4">
                    <button type="button"
                            data-action="comprar"
                            data-planta-id="{{ $planta->id }}"
                            class="flex-1 rounded-lg bg-green-700 py-3 px-6 text-center font-semibold text-white hover:bg-green-800 transition-colors">
                        Comprar
                    </button>
                    @if ($planta->stock > 1)
                        <button type="button"
                                data-action="carrinho"
                                data-planta-id="{{ $planta->id }}"
                                class="flex-1 rounded-lg border-2 border-green-700 py-3 px-6 text-center font-semibold text-green-700 hover:bg-green-50 transition-colors">
                            Adicionar ao carrinho
                        </button>
                    @endif
                </div>
            @endunless
        </div>
    </article>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-action]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const action = this.dataset.action;
                const plantaId = this.dataset.plantaId;
                const url = action === 'comprar'
                    ? '/comprar/' + plantaId
                    : '/carrinho/adicionar/' + plantaId;
                const mensagem = action === 'comprar'
                    ? 'Compra efetuada com sucesso!'
                    : 'Pedido adicionado ao carrinho!';

                this.disabled = true;
                this.innerText = 'A processar...';

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.sucesso) {
                        showToast(data.mensagem || mensagem, 'success');
                        if (action === 'comprar') {
                            updateStockDisplay(-1);
                        }
                    } else {
                        showToast(data.mensagem || 'Erro ao processar', 'error');
                    }
                })
                .catch(() => showToast('Erro de ligação', 'error'))
                .finally(() => {
                    this.disabled = false;
                    this.innerText = action === 'comprar' ? 'Comprar' : 'Adicionar ao carrinho';
                });
            });
        });

        function updateStockDisplay(delta) {
            const stockEl = document.getElementById('stock-value');
            if (!stockEl) return;
            let stock = parseInt(stockEl.innerText, 10);
            stock += delta;
            stockEl.innerText = stock;

            // Desativar botões se stock <= 0
            if (stock <= 0) {
                document.querySelectorAll('[data-action]').forEach(function (btn) {
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                    btn.innerText = 'Esgotado';
                });
            }
        }

        function showToast(msg, type) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-medium transition-opacity duration-300 ' +
                (type === 'success' ? 'bg-green-600' : 'bg-red-600');
            toast.innerText = msg;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    });
</script>
@endpush