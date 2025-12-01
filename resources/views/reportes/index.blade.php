@extends('adminlte::page')

@section('title', 'Reportes')

@section('content_header')
    <h1>Reportes</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de Reportes</h3>
            <div class="card-tools">
                <a href="{{ route('reportes.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Crear Reporte
                </a>
            </div>
        </div>
        
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="width: 10px">ID</th>
                            <th>Tipo</th>
                            <th>Fecha inicio</th>
                            <th>Fecha fin</th>
                            <th style="width: 150px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportes as $reporte)
                            <tr>
                                <td>{{ $reporte->id }}</td>
                                <td>{{ $reporte->tipo }}</td>
                                <td>{{ $reporte->fecha_inicio }}</td>
                                <td>{{ $reporte->fecha_fin }}</td>
                                <td>
                                    <a href="{{ route('reportes.show', $reporte) }}" 
                                       class="btn btn-info btn-sm" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('reportes.edit', $reporte) }}" 
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('reportes.destroy', $reporte) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Estás seguro?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash"></i></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <span class="text-muted">No hay registros disponibles</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer clearfix">
            {{ $reportes->links() }}
        </div>
    </div>
@stop

@section('css')
    {{-- Estilos personalizados --}}
@stop

@section('js')
    <script>
        console.log('Reportes cargadas');
    </script>
@stop