<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';

    protected $fillable = [
        'tipo_movimiento',
        'tipo_item',
        'item_id',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'user_id',
        'referencia',
        'motivo',
        'observaciones'
    ];

    protected $casts = [
        'cantidad' => 'decimal:2',
        'stock_anterior' => 'decimal:2',
        'stock_nuevo' => 'decimal:2'
    ];

    // Relación con usuario responsable
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Obtener el item (producto o insumo)
    public function item()
    {
        if ($this->tipo_item === 'producto') {
            return $this->belongsTo(Producto::class, 'item_id');
        } else {
            return $this->belongsTo(Insumo::class, 'item_id');
        }
    }

    // Registrar movimiento automáticamente
    public static function registrar($tipo_movimiento, $tipo_item, $item_id, $cantidad, $user_id, $referencia = null, $motivo = null)
    {
        $model = $tipo_item === 'producto' ? Producto::find($item_id) : Insumo::find($item_id);
        
        if (!$model) return false;

        $stock_anterior = $tipo_item === 'producto' ? $model->stock : $model->stock_actual;
        
        // Calcular nuevo stock según tipo de movimiento
        if (in_array($tipo_movimiento, ['entrada', 'produccion'])) {
            $stock_nuevo = $stock_anterior + $cantidad;
        } else {
            $stock_nuevo = $stock_anterior - $cantidad;
        }

        // Crear movimiento
        self::create([
            'tipo_movimiento' => $tipo_movimiento,
            'tipo_item' => $tipo_item,
            'item_id' => $item_id,
            'cantidad' => $cantidad,
            'stock_anterior' => $stock_anterior,
            'stock_nuevo' => $stock_nuevo,
            'user_id' => $user_id,
            'referencia' => $referencia,
            'motivo' => $motivo
        ]);

        // Actualizar stock del modelo
        if ($tipo_item === 'producto') {
            $model->update(['stock' => $stock_nuevo]);
        } else {
            $model->update(['stock_actual' => $stock_nuevo]);
        }

        return true;
    }
}