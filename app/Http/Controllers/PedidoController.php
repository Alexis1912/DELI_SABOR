<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    // Listar todos los pedidos
    public function index(Request $request)
    {
        $query = Pedido::with('cliente', 'usuario', 'repartidor');

        // Filtrar por rol
        if (Auth::user()->esRepartidor()) {
            $query->where('repartidor_id', Auth::id());
        }

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_entrega', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_entrega', '<=', $request->fecha_fin);
        }

        $pedidos = $query->orderBy('fecha_entrega', 'asc')->paginate(10);

        return view('pedidos.index', compact('pedidos'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $clientes = Cliente::where('estado', 'activo')->get();
        $productos = Producto::where('estado', 'activo')->get();
        $repartidores = User::where('rol', 'Repartidor')
            ->where('estado', 'activo')
            ->get();

        return view('pedidos.create', compact('clientes', 'productos', 'repartidores'));
    }

    // Guardar nuevo pedido
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_entrega' => 'required|date|after:now',
            'tipo_entrega' => 'required|in:local,domicilio,distribucion',
            'repartidor_id' => 'nullable|exists:users,id',
            'observaciones' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            $detalles = [];

            // Obtener tipo de cliente para aplicar precio
            $cliente = Cliente::findOrFail($request->cliente_id);

            // Calcular total y preparar detalles
            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                
                // Determinar precio según tipo de cliente
                $precio = $cliente->esMayorista() 
                    ? $producto->precio_mayorista 
                    : $producto->precio_minorista;

                $subtotal_item = $precio * $item['cantidad'];
                $total += $subtotal_item;

                $detalles[] = [
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal_item
                ];
            }

            // Crear pedido
            $pedido = Pedido::create([
                'cliente_id' => $request->cliente_id,
                'user_id' => Auth::id(),
                'repartidor_id' => $request->repartidor_id,
                'nro_pedido' => Pedido::generarNroPedido(),
                'total' => $total,
                'fecha_entrega' => $request->fecha_entrega,
                'tipo_entrega' => $request->tipo_entrega,
                'estado' => 'pendiente',
                'observaciones' => $request->observaciones
            ]);

            // Crear detalles del pedido
            foreach ($detalles as $detalle) {
                PedidoDetalle::create(array_merge(
                    ['pedido_id' => $pedido->id],
                    $detalle
                ));
            }

            DB::commit();

            return redirect()->route('pedidos.show', $pedido->id)
                ->with('success', 'Pedido creado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear el pedido: ' . $e->getMessage());
        }
    }

    // Mostrar detalle de pedido
    public function show(Pedido $pedido)
    {
        $pedido->load('cliente', 'usuario', 'repartidor', 'detalles.producto', 'distribucion');
        return view('pedidos.show', compact('pedido'));
    }

    // Mostrar formulario de edición
    public function edit(Pedido $pedido)
    {
        // Solo permitir editar si está pendiente
        if ($pedido->estado !== 'pendiente') {
            return redirect()->route('pedidos.index')
                ->with('error', 'Solo se pueden editar pedidos pendientes');
        }

        $clientes = Cliente::where('estado', 'activo')->get();
        $productos = Producto::where('estado', 'activo')->get();
        $repartidores = User::where('rol', 'Repartidor')
            ->where('estado', 'activo')
            ->get();

        return view('pedidos.edit', compact('pedido', 'clientes', 'productos', 'repartidores'));
    }

    // Actualizar pedido
    public function update(Request $request, Pedido $pedido)
    {
        $validated = $request->validate([
            'fecha_entrega' => 'required|date',
            'repartidor_id' => 'nullable|exists:users,id',
            'observaciones' => 'nullable|string',
        ]);

        $pedido->update($validated);

        return redirect()->route('pedidos.show', $pedido->id)
            ->with('success', 'Pedido actualizado exitosamente');
    }

    // Cambiar estado del pedido
    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        $validated = $request->validate([
            'estado' => 'required|in:pendiente,en_preparacion,listo,en_entrega,entregado,cancelado'
        ]);

        $pedido->update(['estado' => $request->estado]);

        return redirect()->route('pedidos.show', $pedido->id)
            ->with('success', 'Estado del pedido actualizado');
    }

    // Asignar repartidor
    public function asignarRepartidor(Request $request, Pedido $pedido)
    {
        $validated = $request->validate([
            'repartidor_id' => 'required|exists:users,id'
        ]);

        $pedido->update([
            'repartidor_id' => $request->repartidor_id,
            'estado' => 'en_entrega'
        ]);

        return redirect()->route('pedidos.show', $pedido->id)
            ->with('success', 'Repartidor asignado exitosamente');
    }

    // Cancelar pedido
    public function destroy(Pedido $pedido)
    {
        if ($pedido->estado === 'entregado') {
            return redirect()->route('pedidos.index')
                ->with('error', 'No se puede cancelar un pedido ya entregado');
        }

        $pedido->update(['estado' => 'cancelado']);

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido cancelado exitosamente');
    }
}