<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Listar todos los clientes
    public function index(Request $request)
    {
        $query = Cliente::query();

        // Filtros
        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->buscar . '%')
                  ->orWhere('nit', 'like', '%' . $request->buscar . '%')
                  ->orWhere('telefono', 'like', '%' . $request->buscar . '%');
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $clientes = $query->paginate(10);

        return view('clientes.index', compact('clientes'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('clientes.create');
    }

    // Guardar nuevo cliente
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'tipo' => 'required|in:minorista,mayorista,empresa',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string',
            'zona' => 'nullable|string|max:255',
            'estado' => 'required|in:activo,inactivo'
        ]);

        Cliente::create($validated);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado exitosamente');
    }

    // Mostrar detalle de cliente
    public function show(Cliente $cliente)
    {
        $cliente->load('ventas', 'pedidos');
        $totalCompras = $cliente->totalCompras();
        
        return view('clientes.show', compact('cliente', 'totalCompras'));
    }

    // Mostrar formulario de edición
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    // Actualizar cliente
    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'nit' => 'nullable|string|max:20',
            'tipo' => 'required|in:minorista,mayorista,empresa',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string',
            'zona' => 'nullable|string|max:255',
            'estado' => 'required|in:activo,inactivo'
        ]);

        $cliente->update($validated);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado exitosamente');
    }

    // Eliminar cliente
    public function destroy(Cliente $cliente)
    {
        // Verificar si tiene ventas o pedidos
        if ($cliente->ventas()->count() > 0 || $cliente->pedidos()->count() > 0) {
            return redirect()->route('clientes.index')
                ->with('error', 'No se puede eliminar. El cliente tiene ventas o pedidos asociados.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado exitosamente');
    }
}