<?php

namespace App\Http\Controllers;

use App\Models\Planta;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Planta $planta): View|RedirectResponse
    {
        if ($planta->stock <= 0) {
            return back()->withErrors(['stock' => 'Esta planta está esgotada.']);
        }

        return view('checkout.create', compact('planta'));
    }
}