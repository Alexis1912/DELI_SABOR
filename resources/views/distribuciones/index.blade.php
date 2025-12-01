@extends('adminlte::page')

@section('title', 'Distribuciones')

@section('content_header')
    <h1>Distribuciones</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de Distribuciones</h3>
            <div class="card-tools">
                <a href="{{ route('distribuciones.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Crear Distribucion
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
                            <th>Pedido id</th>
                            <th>Fecha entrega</th>
                            <th>Estado</th>
                            <th style="width: 150px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($distribuciones as $distribucion)
                            <tr>
                                <td>{{ $distribucion->id }}</td>
                                <td>{{ $distribucion->pedido_id }}</td>
                                <td>{{ $distribucion->fecha_entrega }}</td>
                                <td>{{ $distribucion->estado }}</td>
                                <td>
                                    <a href="{{ route('distribuciones.show', $distribucion) }}" 
                                       class="btn btn-info btn-sm" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('distribuciones.edit', $distribucion) }}" 
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('distribuciones.destroy', $distribucion) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Estás seguro?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash"></i></button></form>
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
            {{ $distribuciones->links() }}
        </div>
    </div>
@stop

@section('css')
    {{-- Estilos personalizados --}}
@stop

@section('js')
    <script>
        console.log('Distribuciones cargadas');
    </script>
@stop