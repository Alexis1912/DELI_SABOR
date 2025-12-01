<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\DistribucionController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\MovimientoInventarioController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }
    return view('welcome');
})->name('welcome');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('categorias', CategoriaController::class);
    Route::resource('productos', ProductoController::class);
    Route::resource('clientes', ClienteController::class);
    Route::resource('proveedores', ProveedorController::class);
    Route::resource('insumos', InsumoController::class);
    Route::resource('ventas', VentaController::class);
    Route::resource('pedidos', PedidoController::class);
    Route::resource('distribuciones', DistribucionController::class);
    Route::resource('compras', CompraController::class);
    Route::resource('movimientos-inventario', MovimientoInventarioController::class);
    Route::resource('recetas', RecetaController::class);
    Route::resource('reportes', ReporteController::class);
    Route::resource('dashboard', DashboardController::class);
});