<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nombre_completo',
        'email',
        'password',
        'rol',
        'estado',
        'telefono',
        'direccion',
        'ultimo_acceso'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ultimo_acceso' => 'datetime'
        ];
    }

    // Relación con ventas (como cajero)
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }

    // Relación con pedidos registrados
    public function pedidosRegistrados(): HasMany
    {
        return $this->hasMany(Pedido::class, 'user_id');
    }

    // Relación con pedidos como repartidor
    public function pedidosAsignados(): HasMany
    {
        return $this->hasMany(Pedido::class, 'repartidor_id');
    }

    // Relación con distribuciones
    public function distribuciones(): HasMany
    {
        return $this->hasMany(Distribucion::class, 'repartidor_id');
    }

    // Relación con compras
    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class);
    }

    // Relación con movimientos de inventario
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class);
    }

    // Relación con actividades
    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }

    // Verificar rol
    public function esAdministrador(): bool
    {
        return $this->rol === 'Administrador';
    }

    public function esCajero(): bool
    {
        return $this->rol === 'Cajero';
    }

    public function esRepartidor(): bool
    {
        return $this->rol === 'Repartidor';
    }

    public function esInventario(): bool
    {
        return $this->rol === 'Inventario';
    }

    public function esProduccion(): bool
    {
        return $this->rol === 'Produccion';
    }

    // Verificar si está activo
    public function estaActivo(): bool
    {
        return $this->estado === 'activo';
    }
}