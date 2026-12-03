<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\PlantaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Health check para Render (sem BD, sem lógica complexa)
Route::get('/health', function () {
    return response('OK', 200)->header('Content-Type', 'text/plain');
});

Route::get('/', [PlantaController::class, 'index'])->name('plantas.index');
Route::get('/plantas/{planta}', [PlantaController::class, 'show'])->name('plantas.show');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::get('/contacto', [ContactoController::class, 'create'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');

// Comprar / Carrinho (AJAX - sem redirect, retorna JSON)
Route::post('/comprar/{planta}', function (\Illuminate\Http\Request $request, $planta) {
    if (!auth()->check()) {
        return response()->json(['sucesso' => false, 'mensagem' => 'Tem de iniciar sessão para comprar.'], 401);
    }

    $planta = \App\Models\Planta::findOrFail($planta);

    if ($planta->stock <= 0) {
        return response()->json(['sucesso' => false, 'mensagem' => 'Produto esgotado.'], 400);
    }

    $planta->decrement('stock');

    // Criar encomenda
    $encomenda = \App\Models\Encomenda::create([
        'user_id' => auth()->id(),
        'total' => $planta->preco,
        'status' => 'confirmada',
    ]);

    $encomenda->plantas()->attach($planta->id, [
        'quantidade' => 1,
        'preco_unitario' => $planta->preco,
    ]);

    return response()->json(['sucesso' => true, 'mensagem' => 'Compra efetuada com sucesso!']);
})->name('comprar');

Route::post('/carrinho/adicionar/{planta}', function (\Illuminate\Http\Request $request, $planta) {
    if (!auth()->check()) {
        return response()->json(['sucesso' => false, 'mensagem' => 'Tem de iniciar sessão para adicionar ao carrinho.'], 401);
    }

    return response()->json(['sucesso' => true, 'mensagem' => 'Pedido adicionado ao carrinho!']);
})->name('carrinho.adicionar');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/minhas-encomendas', function () {
        $encomendas = auth()->user()->encomendas()->with('plantas')->latest()->paginate(10);
        return view('encomendas.index', compact('encomendas'));
    })->name('minhas-encomendas');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/categorias', [CategoriaController::class, 'adminIndex'])->name('categorias.index');
    Route::get('/categorias/criar', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])->name('categorias.edit');
    Route::patch('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
    Route::get('/plantas', [PlantaController::class, 'adminIndex'])->name('plantas.index');
    Route::get('/plantas/criar', [PlantaController::class, 'create'])->name('plantas.create');
    Route::post('/plantas', [PlantaController::class, 'store'])->name('plantas.store');
    Route::get('/plantas/{planta}/editar', [PlantaController::class, 'edit'])->name('plantas.edit');
    Route::patch('/plantas/{planta}', [PlantaController::class, 'update'])->name('plantas.update');
    Route::delete('/plantas/{planta}', [PlantaController::class, 'destroy'])->name('plantas.destroy');
});

require __DIR__.'/auth.php';
