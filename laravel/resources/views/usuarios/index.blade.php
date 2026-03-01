@extends('layouts.admin')
@section('title', 'Administración de Usuarios')

@section('content')
    <div class="container-fluid py-2">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title">Administración de Usuarios</h1>
                <p class="text-muted mb-0">4 usuarios registrados</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarUsuarioModal"
                style="background-color: #1C3C87;">
                <i class="bi bi-plus"></i> Agregar Usuario
            </button>
        </div>

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-4 p-3">
            <div class="card-body p-0">
                <div class="row g-4">
                    <div class="col-md-5">
                        <label class="form-label text-muted fs-6 mb-2">Buscar</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0 focus-ring focus-ring-light"
                                placeholder="Nombre o email...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-6 mb-2">Rol</label>
                        <select class="form-select focus-ring focus-ring-light">
                            <option value="">Todos</option>
                            <option value="admin">Administrador</option>
                            <option value="cliente">Cliente</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-6 mb-2">Estado</label>
                        <select class="form-select focus-ring focus-ring-light">
                            <option value="">Todos</option>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-muted small mb-0">Mostrando 4 de 4 usuarios</p>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                        <thead class="bg-light text-muted small fw-medium text-uppercase border-bottom">
                            <tr>
                                <th class="ps-4 py-3 border-0 rounded-top-start" style="width: 8%;">ID</th>
                                <th class="py-3 border-0" style="width: 22%;">Nombre</th>
                                <th class="py-3 border-0" style="width: 25%;">Email</th>
                                <th class="py-3 border-0" style="width: 15%;">Rol</th>
                                <th class="py-3 border-0" style="width: 12%;">Estado</th>
                                <th class="py-3 border-0" style="width: 18%;">Fecha Registro</th>
                                <th class="pe-4 py-3 border-0 text-center rounded-top-end" style="width: 10%;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <!-- User 1 -->
                            <tr>
                                <td class="ps-4 py-3 text-muted">1</td>
                                <td class="py-3 fw-bold text-dark">Administrador</td>
                                <td class="py-3 text-muted">admin@gmail.com</td>
                                <td class="py-3">
                                    <span class="badge"
                                        style="background-color: #F3E8FF; color: #9333EA; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Administrador
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge"
                                        style="background-color: #D1FAE5; color: #059669; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Activo
                                    </span>
                                </td>
                                <td class="py-3 text-muted">14/1/2025</td>
                                <td class="pe-4 py-3 text-center">
                                    <button class="btn btn-sm btn-link text-primary p-1"><i
                                            class="bi bi-pencil-square fs-5"></i></button>
                                    <button class="btn btn-sm btn-link text-danger p-1"><i
                                            class="bi bi-trash fs-5"></i></button>
                                </td>
                            </tr>
                            <!-- User 2 -->
                            <tr>
                                <td class="ps-4 py-3 text-muted">2</td>
                                <td class="py-3 fw-bold text-dark">Cliente Demo</td>
                                <td class="py-3 text-muted">cliente@gmail.com</td>
                                <td class="py-3">
                                    <span class="badge"
                                        style="background-color: #EBF1FC; color: #3B82F6; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Cliente
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge"
                                        style="background-color: #D1FAE5; color: #059669; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Activo
                                    </span>
                                </td>
                                <td class="py-3 text-muted">19/12/2025</td>
                                <td class="pe-4 py-3 text-center">
                                    <button class="btn btn-sm btn-link text-primary p-1"><i
                                            class="bi bi-pencil-square fs-5"></i></button>
                                    <button class="btn btn-sm btn-link text-danger p-1"><i
                                            class="bi bi-trash fs-5"></i></button>
                                </td>
                            </tr>
                            <!-- User 3 -->
                            <tr>
                                <td class="ps-4 py-3 text-muted">3</td>
                                <td class="py-3 fw-bold text-dark">María González</td>
                                <td class="py-3 text-muted">maria@gmail.com</td>
                                <td class="py-3">
                                    <span class="badge"
                                        style="background-color: #EBF1FC; color: #3B82F6; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Cliente
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge"
                                        style="background-color: #D1FAE5; color: #059669; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Activo
                                    </span>
                                </td>
                                <td class="py-3 text-muted">4/1/2026</td>
                                <td class="pe-4 py-3 text-center">
                                    <button class="btn btn-sm btn-link text-primary p-1"><i
                                            class="bi bi-pencil-square fs-5"></i></button>
                                    <button class="btn btn-sm btn-link text-danger p-1"><i
                                            class="bi bi-trash fs-5"></i></button>
                                </td>
                            </tr>
                            <!-- User 4 -->
                            <tr>
                                <td class="ps-4 py-3 text-muted">4</td>
                                <td class="py-3 fw-bold text-dark">Pedro Ramírez</td>
                                <td class="py-3 text-muted">pedro@gmail.com</td>
                                <td class="py-3">
                                    <span class="badge"
                                        style="background-color: #EBF1FC; color: #3B82F6; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Cliente
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge flex-shrink-0"
                                        style="background-color: #F3F4F6; color: #6B7280; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Inactivo
                                    </span>
                                </td>
                                <td class="py-3 text-muted">9/11/2025</td>
                                <td class="pe-4 py-3 text-center">
                                    <button class="btn btn-sm btn-link text-primary p-1"><i
                                            class="bi bi-pencil-square fs-5"></i></button>
                                    <button class="btn btn-sm btn-link text-danger p-1"><i
                                            class="bi bi-trash fs-5"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Agregar Usuario -->
    <div class="modal fade" id="agregarUsuarioModal" tabindex="-1" aria-labelledby="agregarUsuarioModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold fs-4" id="agregarUsuarioModalLabel" style="color: #1C3C87;">Agregar
                        Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-medium">Nombre Completo <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Juan Pérez">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-medium">Correo Electrónico <span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control" placeholder="juan@correo.com">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-medium">Rol <span class="text-danger">*</span></label>
                            <select class="form-select">
                                <option value="cliente" selected>Cliente</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-medium">Estado <span class="text-danger">*</span></label>
                            <select class="form-select">
                                <option value="activo" selected>Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-4 border-top-0 d-flex gap-3 justify-content-between">
                    <button type="button" class="btn btn-outline-secondary px-4 m-0" style="border-radius: 0.5rem;"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary px-4 m-0"
                        style="background-color: #1C3C87; border-color: #1C3C87; border-radius: 0.5rem;">Agregar
                        Usuario</button>
                </div>
            </div>
        </div>
    </div>
@endsection