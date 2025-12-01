<?php

namespace App\Http\Controllers;

use App\Models\Receta;
use App\Models\Producto;
use App\Models\Insumo;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    // Listar todas las recetas
    public function index(Request $request)
    {
        $query = Receta::with('producto', 'insumo');

        // Filtro por producto
        if ($request->filled('producto_id')) {
            $query->where('producto_id', $request->producto_id);
        }

        $recetas = $query->paginate(15);
        $productos = Producto::where('estado', 'activo')->get();

        return view('recetas.index', compact('recetas', 'productos'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $productos = Producto::where('estado', 'activo')->get();
        $insumos = Insumo::where('estado', 'activo')->get();

        return view('recetas.create', compact('productos', 'insumos'));
    }

    // Guardar nueva receta
    public function store(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'insumo_id' => 'required|exists:insumos,id',
            'cantidad' => 'required|numeric|min:0.01',
            'unidad_medida' => 'required|string|max:50',
            'observaciones' => 'nullable|string'
        ]);

        // Verificar que no exista la misma combinación
        $existe = Receta::where('producto_id', $request->producto_id)
            ->where('insumo_id', $request->insumo_id)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Ya existe una receta con ese producto e insumo');
        }

        Receta::create($validated);

        return redirect()->route('recetas.index')
            ->with('success', 'Receta creada exitosamente');
    }

    // Mostrar detalle de receta
    public function show(Receta $receta)
    {
        $receta->load('producto', 'insumo');
        $costoReceta = $receta->calcularCosto();

        return view('recetas.show', compact('receta', 'costoReceta'));
    }

    // Mostrar formulario de edición
    public function edit(Receta $receta)
    {
        $productos = Producto::where('estado', 'activo')->get();
        $insumos = Insumo::where('estado', 'activo')->get();

        return view('recetas.edit', compact('receta', 'productos', 'insumos'));
    }

    // Actualizar receta
    public function update(Request $request, Receta $receta)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'insumo_id' => 'required|exists:insumos,id',
            'cantidad' => 'required|numeric|min:0.01',
            'unidad_medida' => 'required|string|max:50',
            'observaciones' => 'nullable|string'
        ]);

        // Verificar que no exista otra receta con la misma combinación
        $existe = Receta::where('producto_id', $request->producto_id)
            ->where('insumo_id', $request->insumo_id)
            ->where('id', '!=', $receta->id)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Ya existe otra receta con ese producto e insumo');
        }

        $receta->update($validated);

        return redirect()->route('recetas.index')
            ->with('success', 'Receta actualizada exitosamente');
    }

    // Eliminar receta
    public function destroy(Receta $receta)
    {
        $receta->delete();

        return redirect()->route('recetas.index')
            ->with('success', 'Receta eliminada exitosamente');
    }

    // Ver receta completa de un producto
    public function verRecetaProducto(Producto $producto)
    {
        $producto->load('recetas.insumo');
        $costoTotal = $producto->recetas->sum(function($receta) {
            return $receta->calcularCosto();
        });

        return view('recetas.producto', compact('producto', 'costoTotal'));
    }

    // Calcular costo de producción
    public function calcularCostoProduccion(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1'
        ]);

        $producto = Producto::with('recetas.insumo')->find($request->producto_id);
        $cantidad = $request->cantidad;

        $costos = [];
        $costoTotal = 0;

        foreach ($producto->recetas as $receta) {
            $cantidad_necesaria = $receta->cantidad * $cantidad;
            $costo = $receta->calcularCosto() * $cantidad;
            
            $costos[] = [
                'insumo' => $receta->insumo->nombre,
                'cantidad_necesaria' => $cantidad_necesaria,
                'unidad' => $receta->unidad_medida,
                'costo' => $costo
            ];

            $costoTotal += $costo;
        }

        return response()->json([
            'producto' => $producto->nombre,
            'cantidad' => $cantidad,
            'costos' => $costos,
            'costo_total' => $costoTotal,
            'costo_unitario' => $costoTotal / $cantidad
        ]);
    }
}