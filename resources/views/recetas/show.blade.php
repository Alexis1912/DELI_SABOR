@extends('adminlte::page')

@section('title', 'Ver Receta')

@section('content_header')
    <h1>Detalle de Receta</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Receta</h3>
            <div class="card-tools">
                <a href="{{ route('recetas.edit', $receta) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('recetas.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $receta->id }}</td>
                    </tr>
                    <tr>
                        <th>Producto</th>
                        <td>{{ $receta->producto_id }}</td>
                    </tr>
                    <tr>
                        <th>Insumo</th>
                        <td>{{ $receta->insumo_id }}</td>
                    </tr>
                    <tr>
                        <th>Cantidad</th>
                        <td>{{ $receta->cantidad }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $receta->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $receta->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop