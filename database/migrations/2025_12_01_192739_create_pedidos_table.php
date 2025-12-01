<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Quien registra
            $table->foreignId('repartidor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nro_pedido')->unique();
            $table->decimal('total', 10, 2);
            $table->dateTime('fecha_entrega');
            $table->enum('tipo_entrega', ['local', 'domicilio', 'distribucion'])->default('local');
            $table->enum('estado', ['pendiente', 'en_preparacion', 'listo', 'en_entrega', 'entregado', 'cancelado'])->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};