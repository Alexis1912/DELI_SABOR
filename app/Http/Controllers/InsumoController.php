<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    // Listar todos los insumos
    public function index(Request $request)
    {
        $query = Insumo::query();

        // Filtros
        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Alerta de stock bajo
        if ($request->filled('stock_bajo')) {
            $query->whereRaw('stock_actual <= stock_minimo');
        }

        $insumos = $query->paginate(10);

        return view('insumos.index', compact('insumos'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('insumos.create');
    }

    // Guardar nuevo insumo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'unidad_medida' => 'required|string|max:50',
            'stock_actual' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'costo_unitario' => 'required|numeric|min:0',
            'estado' => 'required|in:activo,inactivo'
        ]);

        Insumo::create($validated);

        return redirect()->route('insumos.index')
            ->with('success', 'Insumo creado exitosamente');
    }

    // Mostrar detalle de insumo
    public function show(Insumo $insumo)
    {
        $insumo->load('compraDetalles', 'recetas.producto', 'movimientos');
        return view('insumos.show', compact('insumo'));
    }

    // Mostrar formulario de edición
    public function edit(Insumo $insumo)
    {
        return view('insumos.edit', compact('insumo'));
    }

    // Actualizar insumo
    public function update(Request $request, Insumo $insumo)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'unidad_medida' => 'required|string|max:50',
            'stock_actual' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'costo_unitario' => 'required|numeric|min:0',
            'estado' => 'required|in:activo,inactivo'
        ]);

        $insumo->update($validated);

        return redirect()->route('insumos.index')
            ->with('success', 'Insumo actualizado exitosamente');
    }

    // Eliminar insumo
    public function destroy(Insumo $insumo)
    {
        // Verificar si tiene compras o recetas
        if ($insumo->compraDetalles()->count() > 0 || $insumo->recetas()->count() > 0) {
            return redirect()->route('insumos.index')
                ->with('error', 'No se puede eliminar. El insumo tiene compras o recetas asociadas.');
        }

        $insumo->delete();

        return redirect()->route('insumos.index')
            ->with('success', 'Insumo eliminado exitosamente');
    }

    // Alertas de stock bajo
    public function stockBajo()
    {
        $insumos = Insumo::whereRaw('stock_actual <= stock_minimo')
            ->where('estado', 'activo')
            ->get();

        return view('insumos.stock-bajo', compact('insumos'));
    }
}