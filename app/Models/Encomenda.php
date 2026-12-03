<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Encomenda extends Model
{
    protected $fillable = ['user_id', 'total', 'status'];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plantas(): BelongsToMany
    {
        return $this->belongsToMany(Planta::class, 'encomenda_planta')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }

    public function getTotalCalculadoAttribute(): float
    {
        return $this->plantas->sum(fn ($planta) => $planta->pivot->quantidade * $planta->pivot->preco_unitario);
    }
}