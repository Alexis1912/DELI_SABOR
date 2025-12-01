<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Proveedor;
use App\Models\Insumo;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompraController extends Controller
{
    // Listar todas las compras
    public function index(Request $request)
    {
        $query = Compra::with('proveedor', 'usuario');

        // Filtros
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }

        if ($request->filled('estado_pago')) {
            $query->where('estado_pago', $request->estado_pago);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_compra', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_compra', '<=', $request->fecha_fin);
        }

        $compras = $query->orderBy('fecha_compra', 'desc')->paginate(10);
        $proveedores = Proveedor::where('estado', 'activo')->get();
        $totalCompras = $query->sum('total');

        return view('compras.index', compact('compras', 'proveedores', 'totalCompras'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $proveedores = Proveedor::where('estado', 'activo')->get();
        $insumos = Insumo::where('estado', 'activo')->get();

        return view('compras.create', compact('proveedores', 'insumos'));
    }

    // Guardar nueva compra
    public function store(Request $request)
    {
        $validated = $request->validate([
            'proveedor_id' => 'required|exists:proveedores,id',
            'nro_factura' => 'nullable|string|max:50',
            'fecha_compra' => 'required|date',
            'descuento' => 'nullable|numeric|min:0',
            'metodo_pago' => 'nullable|in:efectivo,transferencia,cheque,credito',
            'monto_pagado' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'comprobante' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'insumos' => 'required|array|min:1',
            'insumos.*.insumo_id' => 'required|exists:insumos,id',
            'insumos.*.cantidad' => 'required|numeric|min:0.01',
            'insumos.*.costo_unitario' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $detalles = [];

            // Calcular subtotal
            foreach ($request->insumos as $item) {
                $subtotal_item = $item['cantidad'] * $item['costo_unitario'];
                $subtotal += $subtotal_item;

                $detalles[] = [
                    'insumo_id' => $item['insumo_id'],
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $item['costo_unitario'],
                    'subtotal' => $subtotal_item
                ];
            }

            // Calcular total
            $descuento = $request->descuento ?? 0;
            $total = $subtotal - $descuento;
            $monto_pagado = $request->monto_pagado ?? 0;
            $saldo_pendiente = $total - $monto_pagado;

            // Determinar estado de pago
            $estado_pago = 'pendiente';
            if ($monto_pagado >= $total) {
                $estado_pago = 'pagado';
            } elseif ($monto_pagado > 0) {
                $estado_pago = 'parcial';
            }

            // Subir comprobante
            $comprobante_path = null;
            if ($request->hasFile('comprobante')) {
                $comprobante_path = $request->file('comprobante')->store('comprobantes', 'public');
            }

            // Crear compra
            $compra = Compra::create([
                'proveedor_id' => $request->proveedor_id,
                'user_id' => Auth::id(),
                'nro_factura' => $request->nro_factura,
                'fecha_compra' => $request->fecha_compra,
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'estado_pago' => $estado_pago,
                'monto_pagado' => $monto_pagado,
                'saldo_pendiente' => $saldo_pendiente,
                'metodo_pago' => $request->metodo_pago,
                'observaciones' => $request->observaciones,
                'comprobante' => $comprobante_path
            ]);

            // Crear detalles y actualizar stock de insumos
            foreach ($detalles as $detalle) {
                CompraDetalle::create(array_merge(
                    ['compra_id' => $compra->id],
                    $detalle
                ));

                // Registrar movimiento de inventario
                MovimientoInventario::registrar(
                    'entrada',
                    'insumo',
                    $detalle['insumo_id'],
                    $detalle['cantidad'],
                    Auth::id(),
                    'Compra #' . $compra->id,
                    'Compra a proveedor'
                );

                // Actualizar costo unitario del insumo
                $insumo = Insumo::find($detalle['insumo_id']);
                $insumo->update(['costo_unitario' => $detalle['costo_unitario']]);
            }

            // Actualizar saldo del proveedor
            $proveedor = Proveedor::find($request->proveedor_id);
            $proveedor->increment('saldo_pendiente', $saldo_pendiente);

            DB::commit();

            return redirect()->route('compras.show', $compra->id)
                ->with('success', 'Compra registrada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar la compra: ' . $e->getMessage());
        }
    }

    // Mostrar detalle de compra
    public function show(Compra $compra)
    {
        $compra->load('proveedor', 'usuario', 'detalles.insumo');
        return view('compras.show', compact('compra'));
    }

    // Mostrar formulario de edición
    public function edit(Compra $compra)
    {
        $proveedores = Proveedor::where('estado', 'activo')->get();
        $insumos = Insumo::where('estado', 'activo')->get();

        return view('compras.edit', compact('compra', 'proveedores', 'insumos'));
    }

    // Actualizar compra
    public function update(Request $request, Compra $compra)
    {
        $validated = $request->validate([
            'nro_factura' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
            'comprobante' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        // Subir nuevo comprobante
        if ($request->hasFile('comprobante')) {
            // Eliminar comprobante anterior
            if ($compra->comprobante) {
                Storage::disk('public')->delete($compra->comprobante);
            }
            $validated['comprobante'] = $request->file('comprobante')->store('comprobantes', 'public');
        }

        $compra->update($validated);

        return redirect()->route('compras.show', $compra->id)
            ->with('success', 'Compra actualizada exitosamente');
    }

    // Registrar pago
    public function registrarPago(Request $request, Compra $compra)
    {
        $validated = $request->validate([
            'monto' => 'required|numeric|min:0.01|max:' . $compra->saldo_pendiente,
            'metodo_pago' => 'required|in:efectivo,transferencia,cheque',
            'observaciones' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $nuevo_monto_pagado = $compra->monto_pagado + $request->monto;
            $nuevo_saldo = $compra->total - $nuevo_monto_pagado;

            // Determinar nuevo estado
            $nuevo_estado = 'pendiente';
            if ($nuevo_saldo <= 0) {
                $nuevo_estado = 'pagado';
                $nuevo_saldo = 0;
            } elseif ($nuevo_monto_pagado > 0) {
                $nuevo_estado = 'parcial';
            }

            // Actualizar compra
            $compra->update([
                'monto_pagado' => $nuevo_monto_pagado,
                'saldo_pendiente' => $nuevo_saldo,
                'estado_pago' => $nuevo_estado,
                'metodo_pago' => $request->metodo_pago
            ]);

            // Actualizar saldo del proveedor
            $compra->proveedor->decrement('saldo_pendiente', $request->monto);

            DB::commit();

            return redirect()->route('compras.show', $compra->id)
                ->with('success', 'Pago registrado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar el pago: ' . $e->getMessage());
        }
    }

    // Eliminar compra
    public function destroy(Compra $compra)
    {
        // Solo permitir eliminar si está recién creada
        if ($compra->created_at->diffInHours(now()) > 24) {
            return redirect()->route('compras.index')
                ->with('error', 'No se puede eliminar compras con más de 24 horas');
        }

        DB::beginTransaction();

        try {
            // Revertir movimientos de inventario
            foreach ($compra->detalles as $detalle) {
                MovimientoInventario::registrar(
                    'salida',
                    'insumo',
                    $detalle->insumo_id,
                    $detalle->cantidad,
                    Auth::id(),
                    'Eliminación Compra #' . $compra->id,
                    'Compra eliminada'
                );
            }

            // Actualizar saldo del proveedor
            $compra->proveedor->decrement('saldo_pendiente', $compra->saldo_pendiente);

            // Eliminar comprobante
            if ($compra->comprobante) {
                Storage::disk('public')->delete($compra->comprobante);
            }

            // Eliminar compra
            $compra->delete();

            DB::commit();

            return redirect()->route('compras.index')
                ->with('success', 'Compra eliminada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar la compra: ' . $e->getMessage());
        }
    }
}