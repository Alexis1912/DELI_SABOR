<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('accion'); // crear, editar, eliminar, login, logout
            $table->string('modulo'); // usuarios, ventas, productos, etc.
            $table->string('descripcion');
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->json('datos_anteriores')->nullable(); // Para auditoría
            $table->json('datos_nuevos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};