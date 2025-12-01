<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribucion extends Model
{
    protected $table = 'distribuciones';

    protected $fillable = [
        'pedido_id',
        'repartidor_id',
        'cliente_id',
        'fecha_salida',
        'fecha_entrega',
        'estado',
        'observaciones',
        'incidencias'
    ];

    protected $casts = [
        'fecha_salida' => 'datetime',
        'fecha_entrega' => 'datetime'
    ];

    // Relación con pedido
    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    // Relación con repartidor
    public function repartidor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'repartidor_id');
    }

    // Relación con cliente
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Calcular tiempo de entrega
    public function tiempoEntrega()
    {
        if ($this->fecha_entrega) {
            return $this->fecha_salida->diffInMinutes($this->fecha_entrega);
        }
        return null;
    }
}