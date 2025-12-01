<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'categoria_id',
        'descripcion',
        'precio_minorista',
        'precio_mayorista',
        'stock',
        'stock_minimo',
        'tipo',
        'estado',
        'imagen',
        'receta'
    ];

    protected $casts = [
        'precio_minorista' => 'decimal:2',
        'precio_mayorista' => 'decimal:2',
        'stock' => 'integer',
        'stock_minimo' => 'integer'
    ];

    // Relación con categoría
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    // Relación con ventas
    public function ventaDetalles(): HasMany
    {
        return $this->hasMany(VentaDetalle::class);
    }

    // Relación con pedidos
    public function pedidoDetalles(): HasMany
    {
        return $this->hasMany(PedidoDetalle::class);
    }

    // Relación con recetas (ingredientes)
    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class);
    }

    // Relación con movimientos de inventario
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'item_id')
            ->where('tipo_item', 'producto');
    }

    // Verificar si el stock está bajo
    public function stockBajo(): bool
    {
        return $this->stock <= $this->stock_minimo;
    }
}