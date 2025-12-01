@extends('adminlte::page')

@section('title', 'Editar Reporte')

@section('content_header')
    <h1>Editar Reporte</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Editar Reporte</h3>
        </div>
        
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reportes.update', $reporte) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="tipo">Tipo <span class="text-danger">*</span></label>
                    <select class="form-control @error('tipo') is-invalid @enderror" 
                            id="tipo" 
                            name="tipo" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="ventas" {{ old('tipo', $reporte->tipo) == 'ventas' ? 'selected' : '' }}>Ventas</option>
                        <option value="compras" {{ old('tipo', $reporte->tipo) == 'compras' ? 'selected' : '' }}>Compras</option>
                        <option value="inventario" {{ old('tipo', $reporte->tipo) == 'inventario' ? 'selected' : '' }}>Inventario</option>
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fecha_inicio">Fecha Inicio <span class="text-danger">*</span></label>
                    <input type="date" 
                           class="form-control @error('fecha_inicio') is-invalid @enderror" 
                           id="fecha_inicio" 
                           name="fecha_inicio" 
                           value="{{ old('fecha_inicio', $reporte->fecha_inicio) }}"
                            required>
                    @error('fecha_inicio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fecha_fin">Fecha Fin <span class="text-danger">*</span></label>
                    <input type="date" 
                           class="form-control @error('fecha_fin') is-invalid @enderror" 
                           id="fecha_fin" 
                           name="fecha_fin" 
                           value="{{ old('fecha_fin', $reporte->fecha_fin) }}"
                            required>
                    @error('fecha_fin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('reportes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop