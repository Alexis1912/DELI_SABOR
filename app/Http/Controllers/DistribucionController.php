<?php

namespace App\Http\Controllers;

use App\Models\Distribucion;
use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\User;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DistribucionController extends Controller
{
    // Listar todas las distribuciones
    public function index(Request $request)
    {
        $query = Distribucion::with('pedido', 'cliente', 'repartidor');

        // Filtrar por repartidor si no es admin
        if (Auth::user()->esRepartidor()) {
            $query->where('repartidor_id', Auth::id());
        }

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('repartidor_id')) {
            $query->where('repartidor_id', $request->repartidor_id);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_salida', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_salida', '<=', $request->fecha_fin);
        }

        $distribuciones = $query->orderBy('fecha_salida', 'desc')->paginate(10);
        
        $repartidores = User::where('rol', 'Repartidor')
            ->where('estado', 'activo')
            ->get();

        return view('distribuciones.index', compact('distribuciones', 'repartidores'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        // Solo pedidos listos para distribuir
        $pedidos = Pedido::where('estado', 'listo')
            ->whereDoesntHave('distribucion')
            ->with('cliente')
            ->get();

        $repartidores = User::where('rol', 'Repartidor')
            ->where('estado', 'activo')
            ->get();

        return view('distribuciones.create', compact('pedidos', 'repartidores'));
    }

    // Guardar nueva distribución
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pedido_id' => 'required|exists:pedidos,id',
            'repartidor_id' => 'required|exists:users,id',
            'fecha_salida' => 'required|date',
            'observaciones' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $pedido = Pedido::findOrFail($request->pedido_id);

            // Verificar que el pedido esté listo
            if ($pedido->estado !== 'listo') {
                return back()->with('error', 'El pedido debe estar en estado "Listo" para distribuir');
            }

            // Verificar stock de productos del pedido
            foreach ($pedido->detalles as $detalle) {
                if ($detalle->producto->stock < $detalle->cantidad) {
                    return back()->with('error', "Stock insuficiente para el producto: {$detalle->producto->nombre}");
                }
            }

            // Crear distribución
            $distribucion = Distribucion::create([
                'pedido_id' => $request->pedido_id,
                'repartidor_id' => $request->repartidor_id,
                'cliente_id' => $pedido->cliente_id,
                'fecha_salida' => $request->fecha_salida,
                'estado' => 'pendiente',
                'observaciones' => $request->observaciones
            ]);

            // Actualizar estado del pedido
            $pedido->update([
                'estado' => 'en_entrega',
                'repartidor_id' => $request->repartidor_id
            ]);

            // Descontar stock de productos
            foreach ($pedido->detalles as $detalle) {
                MovimientoInventario::registrar(
                    'salida',
                    'producto',
                    $detalle->producto_id,
                    $detalle->cantidad,
                    Auth::id(),
                    'Distribución #' . $distribucion->id,
                    'Salida por distribución'
                );
            }

            DB::commit();

            return redirect()->route('distribuciones.show', $distribucion->id)
                ->with('success', 'Distribución creada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear la distribución: ' . $e->getMessage());
        }
    }

    // Mostrar detalle de distribución
    public function show(Distribucion $distribucion)
    {
        $distribucion->load('pedido.detalles.producto', 'cliente', 'repartidor');
        return view('distribuciones.show', compact('distribucion'));
    }

    // Mostrar formulario de edición
    public function edit(Distribucion $distribucion)
    {
        // Solo permitir editar si está pendiente o en camino
        if (!in_array($distribucion->estado, ['pendiente', 'en_camino'])) {
            return redirect()->route('distribuciones.index')
                ->with('error', 'No se puede editar una distribución entregada o devuelta');
        }

        $repartidores = User::where('rol', 'Repartidor')
            ->where('estado', 'activo')
            ->get();

        return view('distribuciones.edit', compact('distribucion', 'repartidores'));
    }

    // Actualizar distribución
    public function update(Request $request, Distribucion $distribucion)
    {
        $validated = $request->validate([
            'repartidor_id' => 'required|exists:users,id',
            'observaciones' => 'nullable|string'
        ]);

        $distribucion->update($validated);

        // Actualizar repartidor del pedido
        $distribucion->pedido->update(['repartidor_id' => $request->repartidor_id]);

        return redirect()->route('distribuciones.show', $distribucion->id)
            ->with('success', 'Distribución actualizada exitosamente');
    }

    // Cambiar estado de distribución
    public function cambiarEstado(Request $request, Distribucion $distribucion)
    {
        $validated = $request->validate([
            'estado' => 'required|in:pendiente,en_camino,entregado,devuelto',
            'incidencias' => 'nullable|string'
        ]);

        $data = ['estado' => $request->estado];

        // Si se marca como entregado, registrar fecha de entrega
        if ($request->estado === 'entregado') {
            $data['fecha_entrega'] = now();
            
            // Actualizar estado del pedido
            $distribucion->pedido->update(['estado' => 'entregado']);
        }

        // Si hay incidencias
        if ($request->filled('incidencias')) {
            $data['incidencias'] = $request->incidencias;
        }

        $distribucion->update($data);

        return redirect()->route('distribuciones.show', $distribucion->id)
            ->with('success', 'Estado actualizado exitosamente');
    }

    // Confirmar entrega (para repartidores)
    public function confirmarEntrega(Request $request, Distribucion $distribucion)
    {
        $validated = $request->validate([
            'observaciones' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $distribucion->update([
                'estado' => 'entregado',
                'fecha_entrega' => now(),
                'observaciones' => $request->observaciones
            ]);

            // Actualizar estado del pedido
            $distribucion->pedido->update(['estado' => 'entregado']);

            DB::commit();

            return redirect()->route('distribuciones.index')
                ->with('success', 'Entrega confirmada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al confirmar entrega: ' . $e->getMessage());
        }
    }

    // Reportar incidencia
    public function reportarIncidencia(Request $request, Distribucion $distribucion)
    {
        $validated = $request->validate([
            'incidencias' => 'required|string'
        ]);

        $distribucion->update([
            'estado' => 'devuelto',
            'incidencias' => $request->incidencias,
            'fecha_entrega' => now()
        ]);

        // Devolver productos al stock
        foreach ($distribucion->pedido->detalles as $detalle) {
            MovimientoInventario::registrar(
                'entrada',
                'producto',
                $detalle->producto_id,
                $detalle->cantidad,
                Auth::id(),
                'Devolución Distribución #' . $distribucion->id,
                'Devolución por incidencia'
            );
        }

        return redirect()->route('distribuciones.show', $distribucion->id)
            ->with('success', 'Incidencia reportada y productos devueltos al stock');
    }

    // Eliminar distribución
    public function destroy(Distribucion $distribucion)
    {
        // Solo permitir eliminar si está pendiente
        if ($distribucion->estado !== 'pendiente') {
            return redirect()->route('distribuciones.index')
                ->with('error', 'Solo se pueden eliminar distribuciones pendientes');
        }

        DB::beginTransaction();

        try {
            // Devolver el pedido a estado "listo"
            $distribucion->pedido->update(['estado' => 'listo']);

            // Eliminar distribución
            $distribucion->delete();

            DB::commit();

            return redirect()->route('distribuciones.index')
                ->with('success', 'Distribución eliminada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar distribución: ' . $e->getMessage());
        }
    }
}