@extends('adminlte::page')

@section('title', 'Ver Compra')

@section('content_header')
    <h1>Detalle de Compra</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Compra</h3>
            <div class="card-tools">
                <a href="{{ route('compras.edit', $compra) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('compras.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $compra->id }}</td>
                    </tr>
                    <tr>
                        <th>Proveedor</th>
                        <td>{{ $compra->proveedor_id }}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td>{{ $compra->total }}</td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>{{ $compra->fecha }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $compra->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $compra->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop