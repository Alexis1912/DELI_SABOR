@extends('adminlte::page')

@section('title', 'Ver Proveedor')

@section('content_header')
    <h1>Detalle de Proveedor</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Proveedor</h3>
            <div class="card-tools">
                <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('proveedores.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $proveedor->id }}</td>
                    </tr>
                    <tr>
                        <th>Nombre</th>
                        <td>{{ $proveedor->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $proveedor->email }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono</th>
                        <td>{{ $proveedor->telefono }}</td>
                    </tr>
                    <tr>
                        <th>Dirección</th>
                        <td>{{ $proveedor->direccion }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $proveedor->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $proveedor->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop