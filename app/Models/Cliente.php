<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'nit',
        'tipo',
        'telefono',
        'email',
        'direccion',
        'zona',
        'estado'
    ];

    // Relación con ventas
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }

    // Relación con pedidos
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    // Relación con distribuciones
    public function distribuciones(): HasMany
    {
        return $this->hasMany(Distribucion::class);
    }

    // Calcular total de compras
    public function totalCompras()
    {
        return $this->ventas()->sum('total');
    }

    // Verificar si es mayorista
    public function esMayorista(): bool
    {
        return $this->tipo === 'mayorista';
    }
}