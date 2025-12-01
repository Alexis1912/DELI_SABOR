@extends('adminlte::page')

@section('title', 'Ver Venta')

@section('content_header')
    <h1>Detalle de Venta</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Venta</h3>
            <div class="card-tools">
                <a href="{{ route('ventas.edit', $venta) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('ventas.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $venta->id }}</td>
                    </tr>
                    <tr>
                        <th>Cliente</th>
                        <td>{{ $venta->cliente_id }}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td>{{ $venta->total }}</td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>{{ $venta->fecha }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $venta->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop