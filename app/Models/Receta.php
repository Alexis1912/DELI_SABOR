<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receta extends Model
{
    protected $fillable = [
        'producto_id',
        'insumo_id',
        'cantidad',
        'unidad_medida',
        'observaciones'
    ];

    protected $casts = [
        'cantidad' => 'decimal:2'
    ];

    // Relación con producto
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    // Relación con insumo
    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }

    // Calcular costo de la receta
    public function calcularCosto()
    {
        return $this->cantidad * $this->insumo->costo_unitario;
    }

    // Verificar disponibilidad de insumos
    public function tieneInsumosSuficientes($cantidad_producir = 1)
    {
        $cantidad_necesaria = $this->cantidad * $cantidad_producir;
        return $this->insumo->stock_actual >= $cantidad_necesaria;
    }
}