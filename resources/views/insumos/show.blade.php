@extends('adminlte::page')

@section('title', 'Ver Insumo')

@section('content_header')
    <h1>Detalle de Insumo</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Insumo</h3>
            <div class="card-tools">
                <a href="{{ route('insumos.edit', $insumo) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('insumos.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $insumo->id }}</td>
                    </tr>
                    <tr>
                        <th>Nombre</th>
                        <td>{{ $insumo->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Descripción</th>
                        <td>{{ $insumo->descripcion }}</td>
                    </tr>
                    <tr>
                        <th>Stock</th>
                        <td>{{ $insumo->stock }}</td>
                    </tr>
                    <tr>
                        <th>Proveedor</th>
                        <td>{{ $insumo->proveedor_id }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $insumo->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $insumo->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop