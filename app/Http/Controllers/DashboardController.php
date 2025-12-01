<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Insumo;
use App\Models\Distribucion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Dashboard según rol
        if ($user->esAdministrador()) {
            return $this->dashboardAdministrador();
        } elseif ($user->esCajero()) {
            return $this->dashboardCajero();
        } elseif ($user->esRepartidor()) {
            return $this->dashboardRepartidor();
        } elseif ($user->esInventario()) {
            return $this->dashboardInventario();
        } elseif ($user->esProduccion()) {
            return $this->dashboardProduccion();
        }

        return view('dashboard');
    }

    private function dashboardAdministrador()
    {
        $data = [
            'ventasHoy' => Venta::whereDate('created_at', today())->sum('total'),
            'ventasMes' => Venta::whereMonth('created_at', now()->month)->sum('total'),
            'pedidosPendientes' => Pedido::whereIn('estado', ['pendiente', 'en_preparacion'])->count(),
            'productosStockBajo' => Producto::whereRaw('stock <= stock_minimo')->count(),
            'distribucionesActivas' => Distribucion::whereIn('estado', ['pendiente', 'en_camino'])->count()
        ];

        return view('dashboard.administrador', $data);
    }

    private function dashboardCajero()
    {
        $data = [
            'ventasHoy' => Venta::whereDate('created_at', today())
                ->where('user_id', Auth::id())
                ->sum('total'),

            'cantidadVentas' => Venta::whereDate('created_at', today())
                ->where('user_id', Auth::id())
                ->count(),

            'productos' => Producto::where('estado', 'activo')
                ->where('stock', '>', 0)
                ->get()
        ];

        return view('dashboard.cajero', $data);
    }

    private function dashboardRepartidor()
    {
        $data = [
            'distribucionesPendientes' => Distribucion::where('repartidor_id', Auth::id())
                ->whereIn('estado', ['pendiente', 'en_camino'])
                ->with('pedido', 'cliente')
                ->get(),

            'distribucionesHoy' => Distribucion::where('repartidor_id', Auth::id())
                ->whereDate('fecha_salida', today())
                ->count()
        ];

        return view('dashboard.repartidor', $data);
    }

    private function dashboardInventario()
    {
        $data = [
            'productosStockBajo' => Producto::whereRaw('stock <= stock_minimo')
                ->where('estado', 'activo')
                ->get(),

            'insumosStockBajo' => Insumo::whereRaw('stock_actual <= stock_minimo')
                ->where('estado', 'activo')
                ->get()
        ];

        return view('dashboard.inventario', $data);
    }

    private function dashboardProduccion()
    {
        $data = [
            'pedidosProduccion' => Pedido::whereIn('estado', ['pendiente', 'en_preparacion'])
                ->with('detalles.producto')
                ->get(),

            'productos' => Producto::where('tipo', 'salteña')
                ->where('estado', 'activo')
                ->with('recetas.insumo')
                ->get(),
        ];

        return view('dashboard.produccion', $data);
    }
}
