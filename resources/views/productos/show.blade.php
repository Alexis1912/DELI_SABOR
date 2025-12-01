@extends('adminlte::page')

@section('title', 'Ver Producto')

@section('content_header')
    <h1>Detalle de Producto</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Producto</h3>
            <div class="card-tools">
                <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $producto->id }}</td>
                    </tr>
                    <tr>
                        <th>Nombre</th>
                        <td>{{ $producto->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Descripción</th>
                        <td>{{ $producto->descripcion }}</td>
                    </tr>
                    <tr>
                        <th>Precio</th>
                        <td>{{ $producto->precio }}</td>
                    </tr>
                    <tr>
                        <th>Categoría</th>
                        <td>{{ $producto->categoria_id }}</td>
                    </tr>
                    <tr>
                        <th>Stock</th>
                        <td>{{ $producto->stock }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>{{ $producto->estado }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $producto->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop