@extends('layouts.admin')
@section('title', 'Inventario')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Inventario de Autopartes</h2>
        <a href="{{ route('inventario.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Crear Autoparte</a>
    </div>
    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Buscar...">
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Producto 1 -->
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Frenos de Disco Delanteros</h5>
                            <p class="card-text">Marca: Brembo</p>
                            <p class="card-text">Categoría: electricidad</p>
                            <p class="card-text">Precio: $1,299</p>
                            <p class="card-text">Stock: 15</p>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-sm btn-outline-primary">Editar</a>
                                <span class="badge bg-success">Disponible</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Producto 2 -->
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Filtro de Aceite Premium</h5>
                            <p class="card-text">Marca: Bosch</p>
                            <p class="card-text">Categoría: filtros</p>
                            <p class="card-text">Precio: $350</p>
                            <p class="card-text">Stock: 45</p>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-sm btn-outline-primary">Editar</a>
                                <span class="badge bg-success">Disponible</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Producto 3 -->
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Batería 12V 75Ah</h5>
                            <p class="card-text">Marca: LTH</p>
                            <p class="card-text">Categoría: electricidad</p>
                            <p class="card-text">Precio: $1,850</p>
                            <p class="card-text">Stock: 8</p>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="btn btn-sm btn-outline-primary">Editar</a>
                                <span class="badge bg-warning text-dark">Bajo stock</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection