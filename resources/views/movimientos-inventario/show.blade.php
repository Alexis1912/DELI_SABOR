@extends('adminlte::page')

@section('title', 'Ver MovimientoInventario')

@section('content_header')
    <h1>Detalle de MovimientoInventario</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de MovimientoInventario</h3>
            <div class="card-tools">
                <a href="{{ route('movimientos-inventario.edit', $movimiento) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $movimiento->id }}</td>
                    </tr>
                    <tr>
                        <th>Producto</th>
                        <td>{{ $movimiento->producto_id }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>{{ $movimiento->tipo }}</td>
                    </tr>
                    <tr>
                        <th>Cantidad</th>
                        <td>{{ $movimiento->cantidad }}</td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>{{ $movimiento->fecha }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $movimiento->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop