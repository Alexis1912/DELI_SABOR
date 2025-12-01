<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Listar todas las categorías
    public function index()
    {
        $categorias = Categoria::with('categoriaPadre')->paginate(10);
        return view('categorias.index', compact('categorias'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $categoriasPadre = Categoria::where('estado', 'activo')
            ->whereNull('categoria_padre_id')
            ->get();
        return view('categorias.create', compact('categoriasPadre'));
    }

    // Guardar nueva categoría
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias',
            'descripcion' => 'nullable|string',
            'categoria_padre_id' => 'nullable|exists:categorias,id',
            'estado' => 'required|in:activo,inactivo'
        ]);

        Categoria::create($validated);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría creada exitosamente');
    }

    // Mostrar detalle de categoría
    public function show(Categoria $categoria)
    {
        $categoria->load('productos', 'subcategorias');
        return view('categorias.show', compact('categoria'));
    }

    // Mostrar formulario de edición
    public function edit(Categoria $categoria)
    {
        $categoriasPadre = Categoria::where('estado', 'activo')
            ->whereNull('categoria_padre_id')
            ->where('id', '!=', $categoria->id)
            ->get();
        return view('categorias.edit', compact('categoria', 'categoriasPadre'));
    }

    // Actualizar categoría
    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|string',
            'categoria_padre_id' => 'nullable|exists:categorias,id',
            'estado' => 'required|in:activo,inactivo'
        ]);

        $categoria->update($validated);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría actualizada exitosamente');
    }

    // Eliminar categoría
    public function destroy(Categoria $categoria)
    {
        // Verificar si tiene productos asociados
        if ($categoria->productos()->count() > 0) {
            return redirect()->route('categorias.index')
                ->with('error', 'No se puede eliminar. La categoría tiene productos asociados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría eliminada exitosamente');
    }
}