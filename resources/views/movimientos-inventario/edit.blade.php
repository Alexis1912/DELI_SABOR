@extends('adminlte::page')

@section('title', 'Editar MovimientoInventario')

@section('content_header')
    <h1>Editar MovimientoInventario</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Editar MovimientoInventario</h3>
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

            <form action="{{ route('movimientos-inventario.update', $movimiento) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="producto_id">Producto <span class="text-danger">*</span></label>
                    <select class="form-control @error('producto_id') is-invalid @enderror" 
                            id="producto_id" 
                            name="producto_id" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach($productos as $item)
                            <option value="{{ $item->id }}" {{ old('producto_id', $movimiento->producto_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('producto_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tipo">Tipo <span class="text-danger">*</span></label>
                    <select class="form-control @error('tipo') is-invalid @enderror" 
                            id="tipo" 
                            name="tipo" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="entrada" {{ old('tipo', $movimiento->tipo) == 'entrada' ? 'selected' : '' }}>Entrada</option>
                        <option value="salida" {{ old('tipo', $movimiento->tipo) == 'salida' ? 'selected' : '' }}>Salida</option>
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cantidad">Cantidad <span class="text-danger">*</span></label>
                    <input type="number" 
                           class="form-control @error('cantidad') is-invalid @enderror" 
                           id="cantidad" 
                           name="cantidad" 
                           value="{{ old('cantidad', $movimiento->cantidad) }}"
                           step="0.01" required>
                    @error('cantidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha <span class="text-danger">*</span></label>
                    <input type="date" 
                           class="form-control @error('fecha') is-invalid @enderror" 
                           id="fecha" 
                           name="fecha" 
                           value="{{ old('fecha', $movimiento->fecha) }}"
                            required>
                    @error('fecha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-secondary">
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