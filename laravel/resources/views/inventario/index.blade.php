@extends('layouts.admin')
@section('title', 'Inventario')

@section('content')
    <div class="container-fluid py-2">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title">Gestión de Inventario</h1>
                <p class="text-muted mb-0">9 autopartes en catálogo</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarAutoparteModal">
                <i class="bi bi-plus"></i> Agregar Autoparte
            </button>
        </div>

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-4 p-3">
            <div class="card-body p-0">
                <div class="row g-4">
                    <div class="col-md-8">
                        <label class="form-label text-muted fs-6 mb-2">Buscar</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0 focus-ring focus-ring-light"
                                placeholder="Nombre o marca...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted fs-6 mb-2">Categoría</label>
                        <select class="form-select focus-ring focus-ring-light">
                            <option value="">Todas</option>
                            <option value="frenos">Frenos</option>
                            <option value="filtros">Filtros</option>
                            <option value="electricidad">Electricidad</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-muted small mb-0">Mostrando 9 de 9 autopartes</p>
                </div>
            </div>
        </div>

        <!-- Grid de Productos -->
        <div class="row g-4">
            <!-- Producto 1 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="{{ asset('img/Frenos.jpg') }}" class="card-img-top object-fit-cover" alt="Frenos"
                            style="height: 200px;">
                        <span class="badge position-absolute top-0 end-0 m-3 fs-6"
                            style="background-color: #D1FAE5; color: #059669; border-radius: 12px; padding: 0.4rem 0.8rem;">Stock:
                            15</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-2">
                            <span class="badge" style="background-color: #EBF1FC; color: #1C3C87;">frenos</span>
                        </div>
                        <h5 class="card-title fw-bold mb-1 fs-5">Frenos de Disco Delanteros</h5>
                        <p class="text-muted small mb-3">Brembo</p>
                        <p class="card-text text-muted mb-4 fs-6"
                            style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            Frenos de disco de alta calidad para mayor seguridad y rendimiento. Compatible con la mayoría de
                            los vehículos.
                        </p>
                        <h3 class="fw-bold mb-4 mt-auto" style="color: #1C3C87;">$1,250</h3>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary w-50"
                                style="color: #1C3C87; border-color: #1C3C87;" data-bs-toggle="modal"
                                data-bs-target="#editarAutoparteModal">
                                <i class="bi bi-pencil-square me-1"></i> Editar
                            </button>
                            <button type="button" class="btn btn-danger w-50"
                                style="background-color: #EF4444; border-color: #EF4444;">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Producto 2 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="{{ asset('img/filtro_aceite.jpg') }}" class="card-img-top object-fit-cover" alt="Filtros"
                            style="height: 200px; background-color: #fff;">
                        <span class="badge position-absolute top-0 end-0 m-3 fs-6"
                            style="background-color: #D1FAE5; color: #059669; border-radius: 12px; padding: 0.4rem 0.8rem;">Stock:
                            45</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-2">
                            <span class="badge" style="background-color: #EBF1FC; color: #1C3C87;">filtros</span>
                        </div>
                        <h5 class="card-title fw-bold mb-1 fs-5">Filtro de Aceite Premium</h5>
                        <p class="text-muted small mb-3">Bosch</p>
                        <p class="card-text text-muted mb-4 fs-6"
                            style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            Filtro de aceite de alta eficiencia que protege el motor contra impurezas y prolonga su vida
                            útil.
                        </p>
                        <h3 class="fw-bold mb-4 mt-auto" style="color: #1C3C87;">$350</h3>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary w-50"
                                style="color: #1C3C87; border-color: #1C3C87;" data-bs-toggle="modal"
                                data-bs-target="#editarAutoparteModal">
                                <i class="bi bi-pencil-square me-1"></i> Editar
                            </button>
                            <button type="button" class="btn btn-danger w-50"
                                style="background-color: #EF4444; border-color: #EF4444;">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Producto 3 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="{{ asset('img/BATERIA-KAISE.png') }}" class="card-img-top object-fit-contain p-2"
                            alt="Batería" style="height: 200px; background-color: #fff;">
                        <span class="badge position-absolute top-0 end-0 m-3 fs-6"
                            style="background-color: #FEF3C7; color: #D97706; border-radius: 12px; padding: 0.4rem 0.8rem;">Stock:
                            8</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-2">
                            <span class="badge" style="background-color: #EBF1FC; color: #1C3C87;">electricidad</span>
                        </div>
                        <h5 class="card-title fw-bold mb-1 fs-5">Batería 12V 75Ah</h5>
                        <p class="text-muted small mb-3">LTH</p>
                        <p class="card-text text-muted mb-4 fs-6"
                            style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            Batería de arranque libre de mantenimiento con tecnología de calcio que garantiza mayor
                            duración.
                        </p>
                        <h3 class="fw-bold mb-4 mt-auto" style="color: #1C3C87;">$2,100</h3>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary w-50"
                                style="color: #1C3C87; border-color: #1C3C87;" data-bs-toggle="modal"
                                data-bs-target="#editarAutoparteModal">
                                <i class="bi bi-pencil-square me-1"></i> Editar
                            </button>
                            <button type="button" class="btn btn-danger w-50"
                                style="background-color: #EF4444; border-color: #EF4444;">
                                <i class="bi bi-trash me-1"></i> Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Agregar Autoparte -->
    <div class="modal fade" id="agregarAutoparteModal" tabindex="-1" aria-labelledby="agregarAutoparteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold fs-4" id="agregarAutoparteModalLabel">Agregar Autoparte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form>
                        <div class="mb-3">
                            <label class="form-label text-muted">Nombre de la Autoparte <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Ej. Filtro de Aceite Premium">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Categoría <span class="text-danger">*</span></label>
                                <select class="form-select">
                                    <option value="" disabled selected>Selecciona...</option>
                                    <option value="frenos">Frenos</option>
                                    <option value="filtros">Filtros</option>
                                    <option value="electricidad">Electricidad</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Marca <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Ej. Bosch">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Precio (MXN) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Stock <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Descripción <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="3" placeholder="Detalles de la autoparte..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">URL de Imagen (Opcional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted border-end-0"><i
                                        class="bi bi-upload"></i></span>
                                <input type="url" class="form-control border-start-0 ps-0" placeholder="https://...">
                            </div>
                            <small class="text-muted d-block mt-2">Si no se proporciona, se usará una imagen por
                                defecto</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-4 border-top-0 d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary w-50 m-0"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary w-50 m-0">Agregar Autoparte</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Autoparte -->
    <div class="modal fade" id="editarAutoparteModal" tabindex="-1" aria-labelledby="editarAutoparteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title fw-bold fs-4" id="editarAutoparteModalLabel">Editar Autoparte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form>
                        <div class="mb-3">
                            <label class="form-label text-muted">Nombre de la Autoparte <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" value="Filtro de Aceite Premium">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Categoría <span class="text-danger">*</span></label>
                                <select class="form-select">
                                    <option value="frenos">Frenos</option>
                                    <option value="filtros" selected>Filtros</option>
                                    <option value="electricidad">Electricidad</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Marca <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="Bosch">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Precio (MXN) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" value="350">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Stock <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" value="45">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Descripción <span class="text-danger">*</span></label>
                            <textarea class="form-control"
                                rows="3">Filtro de aceite de alta eficiencia que protege el motor contra impurezas y prolonga su vida útil.</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">URL de Imagen (Opcional)</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-white text-muted border-end-0"><i
                                        class="bi bi-upload"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" value="/img/filtro_aceite.jpg">
                            </div>
                            <small class="text-muted d-block mb-3">Si no se proporciona, se usará una imagen por
                                defecto</small>
                            <label class="form-label text-muted mb-2">Vista Previa</label>
                            <img src="{{ asset('img/filtro_aceite.jpg') }}"
                                class="img-fluid rounded object-fit-contain bg-white border" alt="Vista previa"
                                style="height: 150px; width: 100%;">
                        </div>
                    </form>
                </div>
                <div class="modal-footer p-4 border-top-0 d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary w-50 m-0"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary w-50 m-0">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>
@endsection