<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'nit',
        'representante',
        'telefono',
        'email',
        'direccion',
        'rubro',
        'insumos_que_provee',
        'calificacion',
        'condiciones_pago',
        'saldo_pendiente',
        'estado'
    ];

    protected $casts = [
        'saldo_pendiente' => 'decimal:2'
    ];

    // Relación con compras
    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class);
    }

    // Calcular total de compras realizadas
    public function totalCompras()
    {
        return $this->compras()->sum('total');
    }

    // Verificar si tiene deuda pendiente
    public function tieneDeuda(): bool
    {
        return $this->saldo_pendiente > 0;
    }
}