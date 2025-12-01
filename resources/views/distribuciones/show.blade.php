@extends('adminlte::page')

@section('title', 'Ver Distribucion')

@section('content_header')
    <h1>Detalle de Distribucion</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Distribucion</h3>
            <div class="card-tools">
                <a href="{{ route('distribuciones.edit', $distribucion) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('distribuciones.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $distribucion->id }}</td>
                    </tr>
                    <tr>
                        <th>Pedido</th>
                        <td>{{ $distribucion->pedido_id }}</td>
                    </tr>
                    <tr>
                        <th>Fecha de Entrega</th>
                        <td>{{ $distribucion->fecha_entrega }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>{{ $distribucion->estado }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $distribucion->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $distribucion->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop