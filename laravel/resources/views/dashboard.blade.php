@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid py-2">
        <h1 class="page-title">Panel de Ventas y Pedidos</h1>
        <p class="text-muted mb-4">Métricas y gestión de pedidos en tiempo real</p>

        <!-- Tarjetas de estadísticas -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary"
                                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-currency-dollar fs-5"></i>
                            </div>
                            <i class="bi bi-graph-up-arrow text-success"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 fs-6">Ventas Totales</p>
                            <h3 class="fw-bold mb-1 fs-2">$9,708.3</h3>
                            <small class="text-success fw-medium">+12.5% vs mes anterior</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="p-2 rounded-3"
                                style="background-color: #F3E8FF; color: #9333EA; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box fs-5"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-muted mb-1 fs-6">Total Pedidos</p>
                            <h3 class="fw-bold mb-1 fs-2">3</h3>
                            <small class="text-muted fw-medium">Este mes</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="p-2 rounded-3"
                                style="background-color: #FEF3C7; color: #D97706; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box-seam fs-5"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-muted mb-1 fs-6">Pedidos Pendientes</p>
                            <h3 class="fw-bold mb-1 fs-2">1</h3>
                            <small class="text-muted fw-medium">Requieren atención</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 p-3">
                    <div class="card-body p-0 d-flex flex-column justify-content-between">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="p-2 rounded-3"
                                style="background-color: #D1FAE5; color: #059669; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-check-circle fs-5"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-muted mb-1 fs-6">Pedidos Entregados</p>
                            <h3 class="fw-bold mb-1 fs-2">1</h3>
                            <small class="text-success fw-medium">33% del total</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficas y pedidos por estado -->
        <div class="row g-4 d-flex align-items-stretch">
            <div class="col-md-7 border-0">
                <div class="card shadow-sm h-100 p-2">
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-4 fs-6">Tendencia de Ventas</h5>
                        <div class="flex-grow-1 position-relative" style="min-height: 250px;">
                            <canvas id="ventasChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 border-0">
                <div class="card shadow-sm h-100 p-2">
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-4 fs-6">Pedidos por Estado</h5>
                        <div class="flex-grow-1 position-relative d-flex justify-content-center" style="min-height: 250px;">
                            <canvas id="pedidosChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Productos Más Vendidos -->
        <div class="card border-0 shadow-sm mt-4 p-2">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold fs-5 mb-0">Productos Más Vendidos</h5>
                    <button class="btn btn-danger d-flex align-items-center gap-2" style="background-color: #EF4444; border: none; border-radius: 6px;">
                        <i class="bi bi-file-earmark-arrow-down fs-5"></i> Descargar Reporte de Ventas
                    </button>
                </div>
                <div class="position-relative w-100" style="height: 300px;">
                    <canvas id="topProductosChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Gestión de Pedidos -->
        <div class="card border-0 shadow-sm mt-4 p-2">
            <div class="card-body p-0">
                <div class="p-3 border-bottom">
                    <h5 class="fw-bold fs-5 mb-0">Gestión de Pedidos</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                        <thead class="bg-white text-muted small fw-medium">
                            <tr>
                                <th class="ps-4 py-3 border-bottom-0" style="width: 15%;">Pedido</th>
                                <th class="py-3 border-bottom-0" style="width: 20%;">Fecha</th>
                                <th class="py-3 border-bottom-0" style="width: 10%;">Items</th>
                                <th class="py-3 border-bottom-0" style="width: 15%;">Total</th>
                                <th class="py-3 border-bottom-0" style="width: 15%;">Estado</th>
                                <th class="py-3 border-bottom-0" style="width: 25%;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="border-top">
                            <!-- Pedido 1 -->
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark">#001234</td>
                                <td class="py-3 text-muted">27/1/2026</td>
                                <td class="py-3 text-muted">3</td>
                                <td class="py-3 fw-bold" style="color: #1C3C87;">$3,250.5</td>
                                <td class="py-3">
                                    <span class="badge" style="background-color: #D1FAE5; color: #059669; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Entregado
                                    </span>
                                </td>
                                <td class="py-3">
                                    <select class="form-select form-select-sm d-inline-block w-auto focus-ring focus-ring-light shadow-sm" style="border-radius: 6px; border-color: #D1D5DB; font-size: 0.875rem;">
                                        <option value="pendiente">Pendiente</option>
                                        <option value="procesando">Procesando</option>
                                        <option value="enviado">Enviado</option>
                                        <option value="entregado" selected>Entregado</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                </td>
                            </tr>
                            <!-- Pedido 2 -->
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark">#001235</td>
                                <td class="py-3 text-muted">29/1/2026</td>
                                <td class="py-3 text-muted">2</td>
                                <td class="py-3 fw-bold" style="color: #1C3C87;">$1,890</td>
                                <td class="py-3">
                                    <span class="badge" style="background-color: #F3E8FF; color: #9333EA; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Enviado
                                    </span>
                                </td>
                                <td class="py-3">
                                    <select class="form-select form-select-sm d-inline-block w-auto focus-ring focus-ring-light shadow-sm" style="border-radius: 6px; border-color: #D1D5DB; font-size: 0.875rem;">
                                        <option value="pendiente">Pendiente</option>
                                        <option value="procesando">Procesando</option>
                                        <option value="enviado" selected>Enviado</option>
                                        <option value="entregado">Entregado</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                </td>
                            </tr>
                            <!-- Pedido 3 -->
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark">#001236</td>
                                <td class="py-3 text-muted">31/1/2026</td>
                                <td class="py-3 text-muted">4</td>
                                <td class="py-3 fw-bold" style="color: #1C3C87;">$4,567.8</td>
                                <td class="py-3">
                                    <span class="badge" style="background-color: #EBF1FC; color: #3B82F6; font-weight: 500; font-size: 0.85rem; padding: 0.35em 0.8em; border-radius: 20px;">
                                        Procesando
                                    </span>
                                </td>
                                <td class="py-3">
                                    <select class="form-select form-select-sm d-inline-block w-auto focus-ring focus-ring-light shadow-sm" style="border-radius: 6px; border-color: #D1D5DB; font-size: 0.875rem;">
                                        <option value="pendiente">Pendiente</option>
                                        <option value="procesando" selected>Procesando</option>
                                        <option value="enviado">Enviado</option>
                                        <option value="entregado">Entregado</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Gráfica de tendencias de ventas
        const ctx1 = document.getElementById('ventasChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ventas ($)',
                    data: [42000, 50000, 48000, 60000, 52000, 68000],
                    borderColor: '#1C3C87', // Brand Main
                    backgroundColor: 'rgba(28, 60, 135, 0.1)',
                    tension: 0.4,
                    pointBackgroundColor: '#1C3C87',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: '#1C3C87',
                    fill: false,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#F3F4F6',
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#9CA3AF'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#9CA3AF'
                        }
                    }
                }
            }
        });

        // Gráfica de pedidos por estado (pastel)
        const ctx2 = document.getElementById('pedidosChart').getContext('2d');
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Procesando: 33%', 'Enviado: 33%', 'Entregado: 33%'],
                datasets: [{
                    data: [33, 33, 33],
                    backgroundColor: ['#3B82F6', '#A855F7', '#10B981'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'labeled',
                        display: false // We will use inline labels on pie if supported, or rely on tooltips
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.label;
                            }
                        }
                    }
                },
                layout: {
                    padding: 10
                }
            }
        });

        // Gráfica de Productos Más Vendidos (Barras)
        const ctx3 = document.getElementById('topProductosChart').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: ['Frenos', 'Filtros', 'Baterías', 'Aceites', 'Llantas'],
                datasets: [{
                    label: 'Unidades Vendidas',
                    data: [45, 38, 32, 28, 25],
                    backgroundColor: '#1C3C87',
                    borderRadius: 4,
                    barPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 60,
                        ticks: {
                            stepSize: 15,
                            color: '#9CA3AF'
                        },
                        grid: {
                            color: '#F3F4F6',
                            borderDash: [5, 5],
                            drawBorder: false,
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#6B7280',
                            font: {
                                size: 13
                            }
                        }
                    }
                }
            }
        });
    </script>
@endpush