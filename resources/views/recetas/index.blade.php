@extends('adminlte::page')

@section('title', 'Recetas')

@section('content_header')
    <h1>Recetas</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de Recetas</h3>
            <div class="card-tools">
                <a href="{{ route('recetas.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Crear Receta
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
                            <th>Producto id</th>
                            <th>Insumo id</th>
                            <th>Cantidad</th>
                            <th style="width: 150px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recetas as $receta)
                            <tr>
                                <td>{{ $receta->id }}</td>
                                <td>{{ $receta->producto_id }}</td>
                                <td>{{ $receta->insumo_id }}</td>
                                <td>{{ $receta->cantidad }}</td>
                                <td>
                                    <a href="{{ route('recetas.show', $receta) }}" 
                                       class="btn btn-info btn-sm" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('recetas.edit', $receta) }}" 
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('recetas.destroy', $receta) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Estás seguro?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash"></i></button></form>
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
            {{ $recetas->links() }}
        </div>
    </div>
@stop

@section('css')
    {{-- Estilos personalizados --}}
@stop

@section('js')
    <script>
        console.log('Recetas cargadas');
    </script>
@stop