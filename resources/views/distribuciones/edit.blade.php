@extends('adminlte::page')

@section('title', 'Editar Distribucion')

@section('content_header')
    <h1>Editar Distribucion</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Editar Distribucion</h3>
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

            <form action="{{ route('distribuciones.update', $distribucion) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="pedido_id">Pedido <span class="text-danger">*</span></label>
                    <select class="form-control @error('pedido_id') is-invalid @enderror" 
                            id="pedido_id" 
                            name="pedido_id" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach($pedidos as $item)
                            <option value="{{ $item->id }}" {{ old('pedido_id', $distribucion->pedido_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('pedido_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fecha_entrega">Fecha de Entrega <span class="text-danger">*</span></label>
                    <input type="date" 
                           class="form-control @error('fecha_entrega') is-invalid @enderror" 
                           id="fecha_entrega" 
                           name="fecha_entrega" 
                           value="{{ old('fecha_entrega', $distribucion->fecha_entrega) }}"
                            required>
                    @error('fecha_entrega')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="estado">Estado <span class="text-danger">*</span></label>
                    <select class="form-control @error('estado') is-invalid @enderror" 
                            id="estado" 
                            name="estado" required>
                        <option value="">-- Seleccionar --</option>
                        <option value="pendiente" {{ old('estado', $distribucion->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_ruta" {{ old('estado', $distribucion->estado) == 'en_ruta' ? 'selected' : '' }}>En_ruta</option>
                        <option value="entregado" {{ old('estado', $distribucion->estado) == 'entregado' ? 'selected' : '' }}>Entregado</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('distribuciones.index') }}" class="btn btn-secondary">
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