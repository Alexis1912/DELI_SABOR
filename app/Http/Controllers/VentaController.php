<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VentaController extends Controller
{
    // Listar todas las ventas
    public function index(Request $request)
    {
        $query = Venta::with('cliente', 'usuario');

        // Filtros
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        if ($request->filled('tipo_venta')) {
            $query->where('tipo_venta', $request->tipo_venta);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $ventas = $query->orderBy('created_at', 'desc')->paginate(10);
        $totalVentas = $query->sum('total');

        return view('ventas.index', compact('ventas', 'totalVentas'));
    }

    // Mostrar formulario de creación (Punto de Venta)
    public function create()
    {
        $clientes = Cliente::where('estado', 'activo')->get();
        $productos = Producto::where('estado', 'activo')->where('stock', '>', 0)->get();
        
        return view('ventas.create', compact('clientes', 'productos'));
    }

    // Guardar nueva venta
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'tipo_venta' => 'required|in:minorista,mayorista',
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,qr',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $detalles = [];

            // Calcular subtotal y preparar detalles
            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                
                // Verificar stock
                if ($producto->stock < $item['cantidad']) {
                    return back()->with('error', "Stock insuficiente para el producto: {$producto->nombre}");
                }

                // Determinar precio según tipo de venta
                $precio = $request->tipo_venta === 'mayorista' 
                    ? $producto->precio_mayorista 
                    : $producto->precio_minorista;

                $subtotal_item = $precio * $item['cantidad'];
                $subtotal += $subtotal_item;

                $detalles[] = [
                    'producto' => $producto,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal_item
                ];
            }

            // Calcular total
            $descuento = $request->descuento ?? 0;
            $total = $subtotal - $descuento;

            // Crear venta
            $venta = Venta::create([
                'cliente_id' => $request->cliente_id,
                'user_id' => Auth::id(),
                'nro_factura' => 'F-' . str_pad(Venta::count() + 1, 8, '0', STR_PAD_LEFT),
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'tipo_venta' => $request->tipo_venta,
                'metodo_pago' => $request->metodo_pago,
                'estado' => 'completada',
                'observaciones' => $request->observaciones
            ]);

            // Crear detalles y actualizar inventario
            foreach ($detalles as $detalle) {
                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $detalle['producto']->id,
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                    'subtotal' => $detalle['subtotal']
                ]);

                // Registrar movimiento de inventario
                MovimientoInventario::registrar(
                    'salida',
                    'producto',
                    $detalle['producto']->id,
                    $detalle['cantidad'],
                    Auth::id(),
                    'Venta #' . $venta->id,
                    'Venta en punto de venta'
                );
            }

            DB::commit();

            return redirect()->route('ventas.show', $venta->id)
                ->with('success', 'Venta registrada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar la venta: ' . $e->getMessage());
        }
    }

    // Mostrar detalle de venta
    public function show(Venta $venta)
    {
        $venta->load('cliente', 'usuario', 'detalles.producto');
        return view('ventas.show', compact('venta'));
    }

    // Mostrar formulario de edición
    public function edit(Venta $venta)
    {
        // Solo permitir editar ventas del mismo día
        if ($venta->created_at->isToday() && Auth::user()->esAdministrador()) {
            $clientes = Cliente::where('estado', 'activo')->get();
            $productos = Producto::where('estado', 'activo')->get();
            
            return view('ventas.edit', compact('venta', 'clientes', 'productos'));
        }

        return redirect()->route('ventas.index')
            ->with('error', 'No tiene permisos para editar esta venta');
    }

    // Actualizar venta
    public function update(Request $request, Venta $venta)
    {
        // Solo administrador puede editar
        if (!Auth::user()->esAdministrador()) {
            return redirect()->route('ventas.index')
                ->with('error', 'No tiene permisos para editar ventas');
        }

        $validated = $request->validate([
            'observaciones' => 'nullable|string',
            'estado' => 'required|in:completada,cancelada'
        ]);

        $venta->update($validated);

        return redirect()->route('ventas.index')
            ->with('success', 'Venta actualizada exitosamente');
    }

    // Cancelar venta (solo administrador)
    public function destroy(Venta $venta)
    {
        if (!Auth::user()->esAdministrador()) {
            return redirect()->route('ventas.index')
                ->with('error', 'No tiene permisos para cancelar ventas');
        }

        DB::beginTransaction();

        try {
            // Restaurar stock de los productos
            foreach ($venta->detalles as $detalle) {
                MovimientoInventario::registrar(
                    'entrada',
                    'producto',
                    $detalle->producto_id,
                    $detalle->cantidad,
                    Auth::id(),
                    'Cancelación Venta #' . $venta->id,
                    'Venta cancelada'
                );
            }

            // Cambiar estado a cancelada
            $venta->update(['estado' => 'cancelada']);

            DB::commit();

            return redirect()->route('ventas.index')
                ->with('success', 'Venta cancelada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al cancelar la venta: ' . $e->getMessage());
        }
    }

    // Reporte diario de ventas
    public function reporteDiario()
    {
        $hoy = now()->toDateString();
        $ventas = Venta::with('detalles.producto')
            ->whereDate('created_at', $hoy)
            ->where('estado', 'completada')
            ->get();

        $totalVentas = $ventas->sum('total');
        $ventasMinorista = $ventas->where('tipo_venta', 'minorista')->sum('total');
        $ventasMayorista = $ventas->where('tipo_venta', 'mayorista')->sum('total');

        return view('ventas.reporte-diario', compact(
            'ventas', 
            'totalVentas', 
            'ventasMinorista', 
            'ventasMayorista'
        ));
    }

    // Imprimir factura/ticket
    public function imprimirFactura(Venta $venta)
    {
        $venta->load('cliente', 'detalles.producto');
        return view('ventas.factura', compact('venta'));
    }
}