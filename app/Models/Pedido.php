<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pedido extends Model
{
    protected $fillable = [
        'cliente_id',
        'user_id',
        'repartidor_id',
        'nro_pedido',
        'total',
        'fecha_entrega',
        'tipo_entrega',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'fecha_entrega' => 'datetime'
    ];

    // Relación con cliente
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Relación con usuario que registra
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con repartidor
    public function repartidor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'repartidor_id');
    }

    // Relación con detalles del pedido
    public function detalles(): HasMany
    {
        return $this->hasMany(PedidoDetalle::class);
    }

    // Relación con distribución
    public function distribucion(): HasOne
    {
        return $this->hasOne(Distribucion::class);
    }

    // Generar número de pedido automático
    public static function generarNroPedido()
    {
        $ultimo = self::latest()->first();
        $numero = $ultimo ? intval(substr($ultimo->nro_pedido, 4)) + 1 : 1;
        return 'PED-' . str_pad($numero, 6, '0', STR_PAD_LEFT);
    }
}