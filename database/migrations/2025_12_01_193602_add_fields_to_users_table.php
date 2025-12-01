<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombre_completo')->after('name');
            $table->enum('rol', ['Administrador', 'Cajero', 'Produccion', 'Inventario', 'Repartidor'])->after('email');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo')->after('rol');
            $table->string('telefono')->nullable()->after('estado');
            $table->text('direccion')->nullable()->after('telefono');
            $table->timestamp('ultimo_acceso')->nullable()->after('direccion');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nombre_completo', 'rol', 'estado', 'telefono', 'direccion', 'ultimo_acceso']);
        });
    }
};