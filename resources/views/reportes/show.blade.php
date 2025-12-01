@extends('adminlte::page')

@section('title', 'Ver Reporte')

@section('content_header')
    <h1>Detalle de Reporte</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de Reporte</h3>
            <div class="card-tools">
                <a href="{{ route('reportes.edit', $reporte) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('reportes.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="200">ID</th>
                        <td>{{ $reporte->id }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>{{ $reporte->tipo }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Inicio</th>
                        <td>{{ $reporte->fecha_inicio }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Fin</th>
                        <td>{{ $reporte->fecha_fin }}</td>
                    </tr>
                    <tr>
                        <th>Creado</th>
                        <td>{{ $reporte->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado</th>
                        <td>{{ $reporte->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop