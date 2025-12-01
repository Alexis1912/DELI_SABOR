<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompraDetalle extends Model
{
    protected $fillable = [
        'compra_id',
        'insumo_id',
        'cantidad',
        'costo_unitario',
        'subtotal'
    ];

    protected $casts = [
        'cantidad' => 'decimal:2',
        'costo_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2'
    ];

    // Relación con compra
    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class);
    }

    // Relación con insumo
    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }
}