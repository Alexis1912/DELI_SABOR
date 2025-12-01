@extends('adminlte::page')

@section('title', 'Editar Receta')

@section('content_header')
    <h1>Editar Receta</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Editar Receta</h3>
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

            <form action="{{ route('recetas.update', $receta) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="producto_id">Producto <span class="text-danger">*</span></label>
                    <select class="form-control @error('producto_id') is-invalid @enderror" 
                            id="producto_id" 
                            name="producto_id" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach($productos as $item)
                            <option value="{{ $item->id }}" {{ old('producto_id', $receta->producto_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('producto_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="insumo_id">Insumo <span class="text-danger">*</span></label>
                    <select class="form-control @error('insumo_id') is-invalid @enderror" 
                            id="insumo_id" 
                            name="insumo_id" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach($insumos as $item)
                            <option value="{{ $item->id }}" {{ old('insumo_id', $receta->insumo_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('insumo_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cantidad">Cantidad <span class="text-danger">*</span></label>
                    <input type="number" 
                           class="form-control @error('cantidad') is-invalid @enderror" 
                           id="cantidad" 
                           name="cantidad" 
                           value="{{ old('cantidad', $receta->cantidad) }}"
                           step="0.01" required>
                    @error('cantidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('recetas.index') }}" class="btn btn-secondary">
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