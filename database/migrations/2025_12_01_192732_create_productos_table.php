<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->text('descripcion')->nullable();
            $table->decimal('precio_minorista', 10, 2);
            $table->decimal('precio_mayorista', 10, 2);
            $table->integer('stock')->default(0);
            $table->integer('stock_minimo')->default(10);
            $table->enum('tipo', ['salteña', 'bebida', 'postre', 'otro'])->default('salteña');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->string('imagen')->nullable();
            $table->text('receta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};