@extends('adminlte::page')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Crear Dashboard</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('dashboard.store') }}" method="POST">
                        @csrf
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection