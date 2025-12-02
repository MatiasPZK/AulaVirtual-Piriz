@extends('layouts.app')

@section('title', 'Panel de Control')

@section('content')
<div class="container-fluid py-2">
    
    <!-- Encabezado de Bienvenida -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold" style="color: #5D7B6F;">
                ¡Hola, {{ auth()->user()->name }}! 👋
            </h2>
            <p class="text-muted mb-0">Aquí tienes el resumen de lo que está pasando en tu Aula Inteligente hoy.</p>
        </div>
        <div class="col-md-4 text-end">
            <span class="badge bg-light text-dark p-2 border shadow-sm">
                <i class="fas fa-clock me-1 text-secondary"></i> {{ now()->format('d/m/Y H:i') }}
            </span>
        </div>
    </div>

    <!-- TARJETAS DE ESTADÍSTICAS (KPIs) -->
    <div class="row g-4 mb-5">
        <!-- Tarjeta 1: Aulas -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm overflow-hidden hover-scale">
                <div class="card-body d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #ffffff 50%, #e8f5e9 100%);">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Aulas</h6>
                        <h2 class="mb-0 fw-bold text-dark">{{ $totalAulas ?? 0 }}</h2>
                    </div>
                    <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle p-3 shadow-sm">
                        <i class="fas fa-chalkboard fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Docentes -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm overflow-hidden hover-scale">
                <div class="card-body d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #ffffff 50%, #e3f2fd 100%);">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Docentes</h6>
                        <h2 class="mb-0 fw-bold text-dark">{{ $totalDocentes ?? 0 }}</h2>
                    </div>
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle p-3 shadow-sm">
                        <i class="fas fa-user-tie fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Reservas Hoy (Atención) -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm overflow-hidden hover-scale">
                <div class="card-body d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #ffffff 50%, #fff3e0 100%);">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Reservas Hoy</h6>
                        <h2 class="mb-0 fw-bold text-warning">{{ $reservasHoy ?? 0 }}</h2>
                    </div>
                    <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-circle p-3 shadow-sm">
                        <i class="fas fa-calendar-day fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 4: Consumo Energía -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm overflow-hidden hover-scale">
                <div class="card-body d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #ffffff 50%, #ffebee 100%);">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Dispositivos ON</h6>
                        <h2 class="mb-0 fw-bold text-danger">
                            {{ ($focosEncendidos ?? 0) + ($airesEncendidos ?? 0) }}
                        </h2>
                    </div>
                    <div class="icon-shape bg-danger bg-opacity-10 text-danger rounded-circle p-3 shadow-sm">
                        <i class="fas fa-bolt fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN DE GRÁFICOS Y ACTIVIDAD -->
    <div class="row g-4">
        
        <!-- Gráfico Principal -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center mt-2">
                    <h5 class="fw-bold mb-0 text-dark">📊 Uso de Aulas (Semanal)</h5>
                    <button class="btn btn-sm btn-outline-light text-muted"><i class="fas fa-download"></i></button>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="reservasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Lateral: Estado Rápido -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 mt-2">
                    <h5 class="fw-bold mb-0 text-dark">⚡ Estado Energético</h5>
                </div>
                <div class="card-body">
                    <!-- Gráfico Donut -->
                    <div class="mb-4 d-flex justify-content-center" style="height: 200px; position: relative;">
                         <canvas id="energyChart"></canvas>
                    </div>

                    <h6 class="fw-bold text-muted small text-uppercase mb-3">Desglose de consumo</h6>
                    
                    <div class="d-flex align-items-center justify-content-between mb-3 p-2 rounded bg-light border-start border-4 border-warning">
                        <div class="d-flex align-items-center">
                            <div class="p-2 text-warning me-2">
                                <i class="fas fa-lightbulb fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Focos</h6>
                                <small class="text-muted">{{ $focosEncendidos ?? 0 }} encendidos</small>
                            </div>
                        </div>
                        <span class="badge bg-warning text-dark">Activo</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-2 rounded bg-light border-start border-4 border-info">
                        <div class="d-flex align-items-center">
                            <div class="p-2 text-info me-2">
                                <i class="fas fa-fan fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Aires</h6>
                                <small class="text-muted">{{ $airesEncendidos ?? 0 }} encendidos</small>
                            </div>
                        </div>
                        <span class="badge bg-info text-dark">Activo</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Accesos Rápidos (Botones inferiores) -->
    <div class="row mt-5 mb-4">
        <h5 class="fw-bold mb-3" style="color: #5D7B6F;">🚀 Accesos Rápidos</h5>
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('reservas.create') }}" class="btn w-100 p-3 shadow-sm border-0 text-start hover-scale" style="background-color: #5D7B6F; color: white; border-radius: 15px;">
                <i class="fas fa-plus-circle fs-4 mb-2"></i><br>Nueva Reserva
            </a>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('focos.index') }}" class="btn w-100 p-3 shadow-sm border-0 text-start bg-white text-dark hover-scale" style="border-radius: 15px;">
                <i class="fas fa-power-off fs-4 mb-2 text-warning"></i><br>Control Focos
            </a>
        </div>
        <div class="col-6 col-md-3 mb-3">
             <a href="{{ route('aires.index') }}" class="btn w-100 p-3 shadow-sm border-0 text-start bg-white text-dark hover-scale" style="border-radius: 15px;">
                <i class="fas fa-thermometer-half fs-4 mb-2 text-info"></i><br>Control Clima
            </a>
        </div>
        <div class="col-6 col-md-3 mb-3">
             <a href="{{ route('cortinas.index') }}" class="btn w-100 p-3 shadow-sm border-0 text-start bg-white text-dark hover-scale" style="border-radius: 15px;">
                <i class="fas fa-window-maximize fs-4 mb-2 text-secondary"></i><br>Cortinas
            </a>
        </div>
    </div>

</div>

<!-- CSS Adicional para efectos -->
<style>
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .icon-shape {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<!-- Scripts para los Gráficos (Chart.js) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Gráfico de Barras (Reservas)
    const ctx = document.getElementById('reservasChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
            datasets: [{
                label: 'Reservas esta semana',
                data: {{ json_encode($datosGrafico ?? [12, 19, 3, 5, 2, 3]) }}, 
                borderColor: '#5D7B6F',
                backgroundColor: 'rgba(93, 123, 111, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#5D7B6F',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#5D7B6F',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    displayColors: false,
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { borderDash: [5, 5], color: '#f0f0f0' },
                    ticks: { font: { family: 'Poppins' } }
                },
                x: { 
                    grid: { display: false },
                    ticks: { font: { family: 'Poppins' } }
                }
            }
        }
    });

    // 2. Gráfico de Dona (Energía)
    const ctxEnergy = document.getElementById('energyChart').getContext('2d');
    new Chart(ctxEnergy, {
        type: 'doughnut',
        data: {
            labels: ['Focos', 'Aires', 'Otros'],
            datasets: [{
                data: [{{ $focosEncendidos ?? 0 }}, {{ $airesEncendidos ?? 0 }}, 2],
                backgroundColor: ['#ffc107', '#0dcaf0', '#e9ecef'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        font: { family: 'Poppins', size: 11 }
                    }
                }
            }
        }
    });
</script>
@endsection