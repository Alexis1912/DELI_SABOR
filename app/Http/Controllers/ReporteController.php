<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Compra;
use App\Models\Producto;
use App\Models\Insumo;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Distribucion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReporteController extends Controller
{
    // Dashboard principal
    public function index()
    {
        // Ventas del día
        $ventasHoy = Venta::whereDate('created_at', today())
            ->where('estado', 'completada')
            ->sum('total');

        // Ventas del mes
        $ventasMes = Venta::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('estado', 'completada')
            ->sum('total');

        // Pedidos pendientes
        $pedidosPendientes = Pedido::whereIn('estado', ['pendiente', 'en_preparacion', 'listo'])
            ->count();

        // Productos con stock bajo
        $productosStockBajo = Producto::whereRaw('stock <= stock_minimo')
            ->where('estado', 'activo')
            ->count();

        // Insumos con stock bajo
        $insumosStockBajo = Insumo::whereRaw('stock_actual <= stock_minimo')
            ->where('estado', 'activo')
            ->count();

        // Distribuciones en camino
        $distribucionesEnCamino = Distribucion::whereIn('estado', ['pendiente', 'en_camino'])
            ->count();

        // Top 5 productos más vendidos del mes
        $topProductos = DB::table('venta_detalles')
            ->join('productos', 'venta_detalles.producto_id', '=', 'productos.id')
            ->join('ventas', 'venta_detalles.venta_id', '=', 'ventas.id')
            ->whereMonth('ventas.created_at', now()->month)
            ->whereYear('ventas.created_at', now()->year)
            ->where('ventas.estado', 'completada')
            ->select('productos.nombre', DB::raw('SUM(venta_detalles.cantidad) as total_vendido'))
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        // Ventas por día (últimos 7 días)
        $ventasSemana = Venta::where('estado', 'completada')
            ->whereBetween('created_at', [now()->subDays(7), now()])
            ->select(
                DB::raw('DATE(created_at) as fecha'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        return view('reportes.dashboard', compact(
            'ventasHoy',
            'ventasMes',
            'pedidosPendientes',
            'productosStockBajo',
            'insumosStockBajo',
            'distribucionesEnCamino',
            'topProductos',
            'ventasSemana'
        ));
    }

    // Reporte de ventas
    public function ventas(Request $request)
    {
        $fecha_inicio = $request->fecha_inicio ?? now()->startOfMonth()->toDateString();
        $fecha_fin = $request->fecha_fin ?? now()->toDateString();

        // Total de ventas
        $totalVentas = Venta::whereBetween('created_at', [$fecha_inicio, $fecha_fin])
            ->where('estado', 'completada')
            ->sum('total');

        // Ventas por tipo
        $ventasMinorista = Venta::whereBetween('created_at', [$fecha_inicio, $fecha_fin])
            ->where('tipo_venta', 'minorista')
            ->where('estado', 'completada')
            ->sum('total');

        $ventasMayorista = Venta::whereBetween('created_at', [$fecha_inicio, $fecha_fin])
            ->where('tipo_venta', 'mayorista')
            ->where('estado', 'completada')
            ->sum('total');

        // Ventas por método de pago
        $ventasPorMetodo = Venta::whereBetween('created_at', [$fecha_inicio, $fecha_fin])
            ->where('estado', 'completada')
            ->select('metodo_pago', DB::raw('SUM(total) as total'))
            ->groupBy('metodo_pago')
            ->get();

        // Productos más vendidos
        $productosMasVendidos = DB::table('venta_detalles')
            ->join('productos', 'venta_detalles.producto_id', '=', 'productos.id')
            ->join('ventas', 'venta_detalles.venta_id', '=', 'ventas.id')
            ->whereBetween('ventas.created_at', [$fecha_inicio, $fecha_fin])
            ->where('ventas.estado', 'completada')
            ->select(
                'productos.nombre',
                DB::raw('SUM(venta_detalles.cantidad) as total_vendido'),
                DB::raw('SUM(venta_detalles.subtotal) as total_ingreso')
            )
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('total_vendido')
            ->limit(10)
            ->get();

        // Ventas por día
        $ventasPorDia = Venta::whereBetween('created_at', [$fecha_inicio, $fecha_fin])
            ->where('estado', 'completada')
            ->select(
                DB::raw('DATE(created_at) as fecha'),
                DB::raw('COUNT(*) as cantidad'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        return view('reportes.ventas', compact(
            'fecha_inicio',
            'fecha_fin',
            'totalVentas',
            'ventasMinorista',
            'ventasMayorista',
            'ventasPorMetodo',
            'productosMasVendidos',
            'ventasPorDia'
        ));
    }

    // Reporte de inventario
    public function inventario()
    {
        // Productos
        $productos = Producto::where('estado', 'activo')
            ->with('categoria')
            ->get();

        $valorInventarioProductos = $productos->sum(function($producto) {
            return $producto->stock * $producto->precio_minorista;
        });

        $productosStockBajo = $productos->filter(function($producto) {
            return $producto->stockBajo();
        });

        // Insumos
        $insumos = Insumo::where('estado', 'activo')->get();

        $valorInventarioInsumos = $insumos->sum(function($insumo) {
            return $insumo->stock_actual * $insumo->costo_unitario;
        });

        $insumosStockBajo = $insumos->filter(function($insumo) {
            return $insumo->stockBajo();
        });

        return view('reportes.inventario', compact(
            'productos',
            'valorInventarioProductos',
            'productosStockBajo',
            'insumos',
            'valorInventarioInsumos',
            'insumosStockBajo'
        ));
    }

    // Reporte de compras
    public function compras(Request $request)
    {
        $fecha_inicio = $request->fecha_inicio ?? now()->startOfMonth()->toDateString();
        $fecha_fin = $request->fecha_fin ?? now()->toDateString();

        // Total de compras
        $totalCompras = Compra::whereBetween('fecha_compra', [$fecha_inicio, $fecha_fin])
            ->sum('total');

        // Compras por proveedor
        $comprasPorProveedor = DB::table('compras')
            ->join('proveedores', 'compras.proveedor_id', '=', 'proveedores.id')
            ->whereBetween('compras.fecha_compra', [$fecha_inicio, $fecha_fin])
            ->select(
                'proveedores.nombre',
                DB::raw('COUNT(*) as cantidad_compras'),
                DB::raw('SUM(compras.total) as total')
            )
            ->groupBy('proveedores.id', 'proveedores.nombre')
            ->orderByDesc('total')
            ->get();

        // Estado de pagos
        $pagosPendientes = Compra::where('estado_pago', '!=', 'pagado')
            ->sum('saldo_pendiente');

        // Insumos más comprados
        $insumosMasComprados = DB::table('compra_detalles')
            ->join('insumos', 'compra_detalles.insumo_id', '=', 'insumos.id')
            ->join('compras', 'compra_detalles.compra_id', '=', 'compras.id')
            ->whereBetween('compras.fecha_compra', [$fecha_inicio, $fecha_fin])
            ->select(
                'insumos.nombre',
                DB::raw('SUM(compra_detalles.cantidad) as total_cantidad'),
                DB::raw('SUM(compra_detalles.subtotal) as total_gastado')
            )
            ->groupBy('insumos.id', 'insumos.nombre')
            ->orderByDesc('total_gastado')
            ->limit(10)
            ->get();

        return view('reportes.compras', compact(
            'fecha_inicio',
            'fecha_fin',
            'totalCompras',
            'comprasPorProveedor',
            'pagosPendientes',
            'insumosMasComprados'
        ));
    }

    // Reporte de distribución
    public function distribucion(Request $request)
    {
        $fecha_inicio = $request->fecha_inicio ?? now()->startOfMonth()->toDateString();
        $fecha_fin = $request->fecha_fin ?? now()->toDateString();

        // Distribuciones realizadas
        $distribuciones = Distribucion::with('pedido', 'cliente', 'repartidor')
            ->whereBetween('fecha_salida', [$fecha_inicio, $fecha_fin])
            ->get();

        // Total distribuido
        $totalDistribuido = $distribuciones->sum(function($dist) {
            return $dist->pedido->total;
        });

        // Distribuciones por repartidor
        $distribucionesPorRepartidor = $distribuciones->groupBy('repartidor_id')
            ->map(function($group) {
                return [
                    'repartidor' => $group->first()->repartidor->nombre_completo,
                    'cantidad' => $group->count(),
                    'entregadas' => $group->where('estado', 'entregado')->count(),
                    'pendientes' => $group->whereIn('estado', ['pendiente', 'en_camino'])->count()
                ];
            });

        // Distribuciones por cliente
        $distribucionesPorCliente = DB::table('distribuciones')
            ->join('clientes', 'distribuciones.cliente_id', '=', 'clientes.id')
            ->join('pedidos', 'distribuciones.pedido_id', '=', 'pedidos.id')
            ->whereBetween('distribuciones.fecha_salida', [$fecha_inicio, $fecha_fin])
            ->select(
                'clientes.nombre',
                DB::raw('COUNT(*) as cantidad'),
                DB::raw('SUM(pedidos.total) as total')
            )
            ->groupBy('clientes.id', 'clientes.nombre')
            ->orderByDesc('cantidad')
            ->get();

        return view('reportes.distribucion', compact(
            'fecha_inicio',
            'fecha_fin',
            'distribuciones',
            'totalDistribuido',
            'distribucionesPorRepartidor',
            'distribucionesPorCliente'
        ));
    }

    // Reporte de clientes
    public function clientes()
    {
        // Top clientes por compras
        $topClientes = Cliente::withCount('ventas')
            ->with('ventas')
            ->get()
            ->map(function($cliente) {
                return [
                    'id' => $cliente->id,
                    'nombre' => $cliente->nombre,
                    'tipo' => $cliente->tipo,
                    'total_compras' => $cliente->ventas->sum('total'),
                    'cantidad_compras' => $cliente->ventas_count
                ];
            })
            ->sortByDesc('total_compras')
            ->take(20);

        // Clientes por tipo
        $clientesPorTipo = Cliente::select('tipo', DB::raw('COUNT(*) as cantidad'))
            ->groupBy('tipo')
            ->get();

        return view('reportes.clientes', compact('topClientes', 'clientesPorTipo'));
    }
}