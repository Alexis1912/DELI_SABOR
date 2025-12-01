@extends('adminlte::page')

@section('title', 'Ver Categoria')

@section('content_header')
    <h1>Detalle de Categoria</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Categoria</h3>
            <div class="card-tools">
                <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $categoria->id }}</td>
                    </tr>
                    <tr>
                        <th>Nombre</th>
                        <td>{{ $categoria->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Descripción</th>
                        <td>{{ $categoria->descripcion }}</td>
                    </tr>
                    <tr>
                        <th>Categoría Padre</th>
                        <td>{{ $categoria->categoria_padre_id }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>{{ $categoria->estado }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $categoria->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $categoria->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop