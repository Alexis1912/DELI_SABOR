@extends('adminlte::page')

@section('title', 'Editar Compra')

@section('content_header')
    <h1>Editar Compra</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Editar Compra</h3>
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

            <form action="{{ route('compras.update', $compra) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="proveedor_id">Proveedor <span class="text-danger">*</span></label>
                    <select class="form-control @error('proveedor_id') is-invalid @enderror" 
                            id="proveedor_id" 
                            name="proveedor_id" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach($proveedores as $item)
                            <option value="{{ $item->id }}" {{ old('proveedor_id', $compra->proveedor_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('proveedor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="total">Total <span class="text-danger">*</span></label>
                    <input type="number" 
                           class="form-control @error('total') is-invalid @enderror" 
                           id="total" 
                           name="total" 
                           value="{{ old('total', $compra->total) }}"
                           step="0.01" required>
                    @error('total')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha <span class="text-danger">*</span></label>
                    <input type="date" 
                           class="form-control @error('fecha') is-invalid @enderror" 
                           id="fecha" 
                           name="fecha" 
                           value="{{ old('fecha', $compra->fecha) }}"
                            required>
                    @error('fecha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('compras.index') }}" class="btn btn-secondary">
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