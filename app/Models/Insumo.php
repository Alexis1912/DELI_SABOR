<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Insumo extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'unidad_medida',
        'stock_actual',
        'stock_minimo',
        'costo_unitario',
        'estado'
    ];

    protected $casts = [
        'stock_actual' => 'decimal:2',
        'stock_minimo' => 'decimal:2',
        'costo_unitario' => 'decimal:2'
    ];

    // Relación con compras
    public function compraDetalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class);
    }

    // Relación con recetas
    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class);
    }

    // Relación con movimientos de inventario
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'item_id')
            ->where('tipo_item', 'insumo');
    }

    // Verificar si el stock está bajo
    public function stockBajo(): bool
    {
        return $this->stock_actual <= $this->stock_minimo;
    }
}