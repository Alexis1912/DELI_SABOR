<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\Insumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovimientoInventarioController extends Controller
{
    // Listar todos los movimientos
    public function index(Request $request)
    {
        $query = MovimientoInventario::with('usuario');

        // Filtros
        if ($request->filled('tipo_movimiento')) {
            $query->where('tipo_movimiento', $request->tipo_movimiento);
        }

        if ($request->filled('tipo_item')) {
            $query->where('tipo_item', $request->tipo_item);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('referencia', 'like', '%' . $request->buscar . '%')
                  ->orWhere('motivo', 'like', '%' . $request->buscar . '%');
            });
        }

        $movimientos = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('movimientos.index', compact('movimientos'));
    }

    // Mostrar formulario de ajuste manual
    public function create()
    {
        $productos = Producto::where('estado', 'activo')->get();
        $insumos = Insumo::where('estado', 'activo')->get();

        return view('movimientos.create', compact('productos', 'insumos'));
    }

    // Registrar ajuste manual de inventario
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste,merma',
            'tipo_item' => 'required|in:producto,insumo',
            'item_id' => 'required|integer',
            'cantidad' => 'required|numeric|min:0.01',
            'motivo' => 'required|string|max:255',
            'observaciones' => 'nullable|string'
        ]);

        // Verificar que el item existe
        if ($request->tipo_item === 'producto') {
            $item = Producto::find($request->item_id);
        } else {
            $item = Insumo::find($request->item_id);
        }

        if (!$item) {
            return back()->with('error', 'El item seleccionado no existe');
        }

        // Registrar movimiento
        $resultado = MovimientoInventario::registrar(
            $request->tipo_movimiento,
            $request->tipo_item,
            $request->item_id,
            $request->cantidad,
            Auth::id(),
            'Ajuste Manual',
            $request->motivo
        );

        if ($resultado) {
            return redirect()->route('movimientos.index')
                ->with('success', 'Movimiento registrado exitosamente');
        } else {
            return back()->with('error', 'Error al registrar el movimiento');
        }
    }

    // Mostrar detalle de movimiento
    public function show(MovimientoInventario $movimiento)
    {
        $movimiento->load('usuario');
        
        // Cargar el item relacionado
        if ($movimiento->tipo_item === 'producto') {
            $item = Producto::find($movimiento->item_id);
        } else {
            $item = Insumo::find($movimiento->item_id);
        }

        return view('movimientos.show', compact('movimiento', 'item'));
    }

    // Registrar producción diaria
    public function produccionDiaria()
    {
        $productos = Producto::where('tipo', 'salteña')
            ->where('estado', 'activo')
            ->with('recetas.insumo')
            ->get();

        return view('movimientos.produccion', compact('productos'));
    }

    // Guardar producción diaria
    public function guardarProduccion(Request $request)
    {
        $validated = $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        $errores = [];

        foreach ($request->productos as $item) {
            $producto = Producto::with('recetas.insumo')->find($item['producto_id']);
            $cantidad_producir = $item['cantidad'];

            // Verificar que hay insumos suficientes
            foreach ($producto->recetas as $receta) {
                $cantidad_necesaria = $receta->cantidad * $cantidad_producir;
                
                if ($receta->insumo->stock_actual < $cantidad_necesaria) {
                    $errores[] = "Stock insuficiente de {$receta->insumo->nombre} para producir {$producto->nombre}";
                }
            }

            if (empty($errores)) {
                // Descontar insumos
                foreach ($producto->recetas as $receta) {
                    $cantidad_necesaria = $receta->cantidad * $cantidad_producir;
                    
                    MovimientoInventario::registrar(
                        'salida',
                        'insumo',
                        $receta->insumo_id,
                        $cantidad_necesaria,
                        Auth::id(),
                        'Producción ' . $producto->nombre,
                        'Consumo por producción'
                    );
                }

                // Incrementar stock del producto
                MovimientoInventario::registrar(
                    'produccion',
                    'producto',
                    $producto->id,
                    $cantidad_producir,
                    Auth::id(),
                    'Producción Diaria',
                    'Producción del día'
                );
            }
        }

        if (!empty($errores)) {
            return back()->with('error', implode(', ', $errores));
        }

        return redirect()->route('movimientos.index')
            ->with('success', 'Producción registrada exitosamente');
    }

    // Registrar merma
    public function registrarMerma()
    {
        $productos = Producto::where('estado', 'activo')->get();
        $insumos = Insumo::where('estado', 'activo')->get();

        return view('movimientos.merma', compact('productos', 'insumos'));
    }

    // Guardar merma
    public function guardarMerma(Request $request)
    {
        $validated = $request->validate([
            'tipo_item' => 'required|in:producto,insumo',
            'item_id' => 'required|integer',
            'cantidad' => 'required|numeric|min:0.01',
            'motivo' => 'required|string|max:255',
            'observaciones' => 'nullable|string'
        ]);

        $resultado = MovimientoInventario::registrar(
            'merma',
            $request->tipo_item,
            $request->item_id,
            $request->cantidad,
            Auth::id(),
            'Merma',
            $request->motivo
        );

        if ($resultado) {
            return redirect()->route('movimientos.index')
                ->with('success', 'Merma registrada exitosamente');
        } else {
            return back()->with('error', 'Error al registrar la merma');
        }
    }
}