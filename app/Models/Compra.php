<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compra extends Model
{
    protected $fillable = [
        'proveedor_id',
        'user_id',
        'nro_factura',
        'fecha_compra',
        'subtotal',
        'descuento',
        'total',
        'estado_pago',
        'monto_pagado',
        'saldo_pendiente',
        'metodo_pago',
        'observaciones',
        'comprobante'
    ];

    protected $casts = [
        'fecha_compra' => 'date',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2'
    ];

    // Relación con proveedor
    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    // Relación con usuario que registra
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con detalles de compra
    public function detalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class);
    }

    // Verificar si está pagada completamente
    public function estaPagada(): bool
    {
        return $this->estado_pago === 'pagado';
    }

    // Calcular saldo pendiente
    public function calcularSaldo()
    {
        return $this->total - $this->monto_pagado;
    }
}