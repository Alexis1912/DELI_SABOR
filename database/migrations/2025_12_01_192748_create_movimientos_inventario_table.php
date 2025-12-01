<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_movimiento', ['entrada', 'salida', 'ajuste', 'produccion', 'merma'])->default('entrada');
            $table->enum('tipo_item', ['producto', 'insumo'])->default('producto');
            $table->unsignedBigInteger('item_id'); // ID del producto o insumo
            $table->decimal('cantidad', 10, 2);
            $table->decimal('stock_anterior', 10, 2);
            $table->decimal('stock_nuevo', 10, 2);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Responsable
            $table->string('referencia')->nullable(); // Nro de venta, compra, etc.
            $table->text('motivo')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};