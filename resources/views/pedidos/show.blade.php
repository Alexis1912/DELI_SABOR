@extends('adminlte::page')

@section('title', 'Ver Pedido')

@section('content_header')
    <h1>Detalle de Pedido</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Pedido</h3>
            <div class="card-tools">
                <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('pedidos.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $pedido->id }}</td>
                    </tr>
                    <tr>
                        <th>Cliente</th>
                        <td>{{ $pedido->cliente_id }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>{{ $pedido->estado }}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td>{{ $pedido->total }}</td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>{{ $pedido->fecha }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $pedido->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop