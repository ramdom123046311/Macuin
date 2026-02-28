@extends('layouts.admin')
@section('title', 'Reportes')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Reportes y Consultas Administrativas</h2>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Ventas por período</h5>
                    <form class="row g-3">
                        <div class="col-md-5">
                            <input type="date" class="form-control" placeholder="Desde">
                        </div>
                        <div class="col-md-5">
                            <input type="date" class="form-control" placeholder="Hasta">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">Generar</button>
                        </div>
                    </form>
                    <canvas id="reporteVentas" height="100" class="mt-4"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Productos más vendidos</h5>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Filtro de Aceite</td>
                                <td>45</td>
                                <td>$15,750</td>
                            </tr>
                            <tr>
                                <td>Frenos de Disco</td>
                                <td>12</td>
                                <td>$15,588</td>
                            </tr>
                            <tr>
                                <td>Batería</td>
                                <td>8</td>
                                <td>$14,800</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('reporteVentas').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
            datasets: [{
                label: 'Ventas ($)',
                data: [1200, 1900, 3000, 5000, 8000, 9708],
                backgroundColor: '#0d6efd'
            }]
        }
    });
</script>
@endpush