@extends('layouts.app')

@section('title', 'Control de Iluminación')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #5D7B6F;">💡 Control de Focos</h2>
            <p class="text-muted mb-0">Gestiona la intensidad y el estado de las luces de cada aula.</p>
        </div>
        <!-- El botón crear manual lo dejamos visible pero pequeño, ya es automático -->
        <a href="{{ route('focos.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Manual
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 border-start border-success border-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($focos as $foco)
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <!-- Tarjeta del Foco -->
                <div class="card h-100 border-0 shadow-sm hover-effect {{ $foco->estado ? 'border-top border-warning border-4' : '' }}">
                    <div class="card-body">
                        
                        <!-- Encabezado: Aula e Icono -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">{{ $foco->aula->nombre ?? 'Sin Aula' }}</h5>
                                <span class="badge {{ $foco->estado ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                    {{ $foco->estado ? 'ENCENDIDO' : 'APAGADO' }}
                                </span>
                            </div>
                            <!-- Icono que brilla si está encendido -->
                            <div class="p-3 rounded-circle {{ $foco->estado ? 'bg-warning bg-opacity-25' : 'bg-light' }}">
                                <i class="fas fa-lightbulb fs-2 {{ $foco->estado ? 'text-warning' : 'text-secondary' }}" 
                                   style="{{ $foco->estado ? 'filter: drop-shadow(0 0 5px gold);' : '' }}"></i>
                            </div>
                        </div>

                        <!-- Formulario de Control -->
                        <form action="{{ route('focos.update', $foco->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Switch de Estado (ON/OFF) -->
                            <div class="form-check form-switch mb-3">
                                <!-- Truco: Input hidden para enviar '0' si el checkbox no está marcado -->
                                <input type="hidden" name="estado" value="0">
                                <input class="form-check-input p-2" type="checkbox" role="switch" 
                                       id="estado_{{ $foco->id }}" name="estado" value="1" 
                                       {{ $foco->estado ? 'checked' : '' }} 
                                       onchange="this.form.submit()">
                                <label class="form-check-label fw-bold small text-uppercase" for="estado_{{ $foco->id }}">
                                    Interruptor General
                                </label>
                            </div>

                            <!-- Slider de Intensidad -->
                            <label for="intensidad_{{ $foco->id }}" class="form-label d-flex justify-content-between small fw-bold text-muted">
                                <span>Intensidad</span>
                                <span id="val_{{ $foco->id }}">{{ $foco->intensidad }}%</span>
                            </label>
                            
                            <div class="d-flex align-items-center">
                                <i class="fas fa-sun text-muted small me-2"></i>
                                <input type="range" class="form-range" 
                                       id="intensidad_{{ $foco->id }}" name="intensidad" 
                                       min="0" max="100" step="10" 
                                       value="{{ $foco->intensidad }}"
                                       oninput="document.getElementById('val_{{ $foco->id }}').innerText = this.value + '%'"
                                       onchange="this.form.submit()"> <!-- Se envía al soltar el mouse -->
                                <i class="fas fa-sun text-warning ms-2"></i>
                            </div>

                        </form>
                    </div>
                    
                    <!-- Pie de tarjeta: Botón eliminar discreto -->
                    <div class="card-footer bg-transparent border-0 text-end">
                        <form action="{{ route('focos.destroy', $foco->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-link text-danger btn-sm p-0 text-decoration-none" onclick="return confirm('¿Eliminar este foco?')">
                                <small>Eliminar dispositivo</small>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="text-muted">
                    <i class="fas fa-lightbulb fs-1 mb-3 opacity-25"></i>
                    <h4>No hay focos instalados</h4>
                    <p>Crea un aula nueva y el foco aparecerá aquí automáticamente.</p>
                    <a href="{{ route('aulas.create') }}" class="btn btn-primary" style="background-color: #5D7B6F;">Ir a crear Aula</a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .hover-effect {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .hover-effect:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    /* Estilo personalizado para el slider */
    .form-range::-webkit-slider-thumb {
        background: #5D7B6F;
    }
    .form-check-input:checked {
        background-color: #5D7B6F;
        border-color: #5D7B6F;
    }
</style>
@endsection