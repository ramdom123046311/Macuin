@extends('layouts.admin')
@section('title', 'Administración de Usuarios')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Administración de Usuarios</h2>
        <button class="btn btn-primary"><i class="bi bi-plus"></i> Nuevo Usuario</button>
    </div>
    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <p>4 usuarios registrados</p>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Estatus</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Admin Principal</td>
                        <td>admin@macuin.com</td>
                        <td>Admin</td>
                        <td><span class="badge bg-success">Activo</span></td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Juan Pérez</td>
                        <td>juan@cliente.com</td>
                        <td>Cliente</td>
                        <td><span class="badge bg-success">Activo</span></td>
                        <td>...</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>María García</td>
                        <td>maria@ventas.com</td>
                        <td>Personal</td>
                        <td><span class="badge bg-danger">Inactivo</span></td>
                        <td>...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection