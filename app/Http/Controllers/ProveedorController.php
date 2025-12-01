<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    // Listar todos los proveedores
    public function index(Request $request)
    {
        $query = Proveedor::query();

        // Filtros
        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->buscar . '%')
                  ->orWhere('nit', 'like', '%' . $request->buscar . '%')
                  ->orWhere('rubro', 'like', '%' . $request->buscar . '%');
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $proveedores = $query->paginate(10);

        return view('proveedores.index', compact('proveedores'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('proveedores.create');
    }

    // Guardar nuevo proveedor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'representante' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string',
            'rubro' => 'nullable|string|max:255',
            'insumos_que_provee' => 'nullable|string',
            'calificacion' => 'required|in:excelente,bueno,regular,malo',
            'condiciones_pago' => 'nullable|string',
            'estado' => 'required|in:activo,inactivo'
        ]);

        Proveedor::create($validated);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor creado exitosamente');
    }

    // Mostrar detalle de proveedor
    public function show(Proveedor $proveedor)
    {
        $proveedor->load('compras');
        $totalCompras = $proveedor->totalCompras();
        
        return view('proveedores.show', compact('proveedor', 'totalCompras'));
    }

    // Mostrar formulario de edición
    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    // Actualizar proveedor
    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'representante' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string',
            'rubro' => 'nullable|string|max:255',
            'insumos_que_provee' => 'nullable|string',
            'calificacion' => 'required|in:excelente,bueno,regular,malo',
            'condiciones_pago' => 'nullable|string',
            'saldo_pendiente' => 'nullable|numeric|min:0',
            'estado' => 'required|in:activo,inactivo'
        ]);

        $proveedor->update($validated);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado exitosamente');
    }

    // Eliminar proveedor
    public function destroy(Proveedor $proveedor)
    {
        // Verificar si tiene compras
        if ($proveedor->compras()->count() > 0) {
            return redirect()->route('proveedores.index')
                ->with('error', 'No se puede eliminar. El proveedor tiene compras asociadas.');
        }

        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor eliminado exitosamente');
    }
}