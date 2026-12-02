<?php

namespace App\Http\Controllers;

use App\Models\Planta;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    public function add(Planta $planta): RedirectResponse
    {
        if ($planta->stock <= 0) {
            return back()->withErrors(['stock' => 'Esta planta está esgotada.']);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$planta->id])) {
            $cart[$planta->id]['quantity']++;
        } else {
            $cart[$planta->id] = [
                'nome' => $planta->nome,
                'preco' => $planta->preco,
                'imagem_url' => $planta->imagem_url,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('sucesso', "{$planta->nome} adicionado ao carrinho!");
    }
}