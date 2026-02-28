@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4 fw-bold">Panel de Ventas y Pedidos</h2>
    <p class="text-muted">Métricas y gestión de pedidos en tiempo real</p>
    
    <!-- Tarjetas de estadísticas -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Ventas Totales</p>
                        <h3 class="fw-bold">$9,708.3</h3>
                        <span class="badge bg-success">+12.5% vs mes anterior</span>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-currency-dollar fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Pedidos</p>
                        <h3 class="fw-bold">3</h3>
                        <span class="badge bg-info">Este mes</span>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-cart-check fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pedidos Pendientes</p>
                        <h3 class="fw-bold">1</h3>
                        <span class="badge bg-warning text-dark">Requieren atención</span>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-hourglass-split fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pedidos Entregados</p>
                        <h3 class="fw-bold">1</h3>
                        <span class="badge bg-secondary">33% del total</span>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-check-circle fs-1 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Gráficas y pedidos por estado -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-4">Tendencias de Ventas</h5>
                    <canvas id="ventasChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-4">Pedidos por Estado</h5>
                    <canvas id="pedidosChart" height="200"></canvas>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between">
                            <span>Procesando:</span> <span class="fw-bold">33%</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Enviado:</span> <span class="fw-bold">33%</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Entregado:</span> <span class="fw-bold">33%</span>
                        </div>
                    </div>
                </div>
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
                data: [1200, 1900, 3000, 5000, 8000, 9708.3],
                borderColor: '#0d6efd',
                tension: 0.1,
                fill: false
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Gráfica de pedidos por estado (pastel)
    const ctx2 = document.getElementById('pedidosChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Procesando', 'Enviado', 'Entregado'],
            datasets: [{
                data: [33, 33, 33],
                backgroundColor: ['#ffc107', '#0d6efd', '#198754'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush