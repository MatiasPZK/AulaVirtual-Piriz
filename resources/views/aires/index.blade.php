@extends('layouts.app')

@section('title', 'Control de Climatización')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #5D7B6F;">❄️ Control de Climatización</h2>
            <p class="text-muted mb-0">Regula la temperatura y el encendido de los aires acondicionados.</p>
        </div>
        <a href="{{ route('aires.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Manual
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 border-start border-info border-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($aires as $aire)
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border-0 shadow-sm hover-effect {{ $aire->estado ? 'border-top border-info border-4' : '' }}">
                    <div class="card-body">
                        
                        <!-- Encabezado -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">{{ $aire->aula->nombre ?? 'Sin Aula' }}</h5>
                                <span class="badge {{ $aire->estado ? 'bg-info text-dark' : 'bg-secondary' }}">
                                    {{ $aire->estado ? 'ENCENDIDO' : 'APAGADO' }}
                                </span>
                            </div>
                            <div class="p-3 rounded-circle {{ $aire->estado ? 'bg-info bg-opacity-10' : 'bg-light' }}">
                                <i class="fas fa-fan fs-2 {{ $aire->estado ? 'text-info fa-spin' : 'text-secondary' }}" 
                                   style="{{ $aire->estado ? 'animation-duration: 2s;' : '' }}"></i>
                            </div>
                        </div>

                        <!-- Formulario de Control -->
                        <form action="{{ route('aires.update', $aire->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Switch ON/OFF -->
                            <div class="form-check form-switch mb-4">
                                <input type="hidden" name="estado" value="0">
                                <input class="form-check-input p-2" type="checkbox" role="switch" 
                                       id="estado_{{ $aire->id }}" name="estado" value="1" 
                                       {{ $aire->estado ? 'checked' : '' }} 
                                       onchange="this.form.submit()">
                                <label class="form-check-label fw-bold small text-uppercase" for="estado_{{ $aire->id }}">
                                    Power
                                </label>
                            </div>

                            <!-- Control de Temperatura -->
                            <label class="form-label d-flex justify-content-between small fw-bold text-muted">
                                <span>Temperatura (°C)</span>
                                <span class="text-info fw-bold">{{ $aire->temperatura }}°C</span>
                            </label>
                            
                            <div class="input-group mb-2">
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="adjustTemp('{{ $aire->id }}', -1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                
                                <input type="number" class="form-control text-center fw-bold text-dark" 
                                       id="temp_input_{{ $aire->id }}" name="temperatura" 
                                       value="{{ $aire->temperatura }}" min="16" max="30" readonly>
                                
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="adjustTemp('{{ $aire->id }}', 1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <!-- Botón para confirmar cambio de temperatura -->
                            <button type="submit" class="btn btn-sm btn-light w-100 text-muted" title="Guardar temperatura">
                                <small>Aplicar cambios</small>
                            </button>

                        </form>
                    </div>
                    
                    <div class="card-footer bg-transparent border-0 text-end">
                        <form action="{{ route('aires.destroy', $aire->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-link text-danger btn-sm p-0 text-decoration-none" onclick="return confirm('¿Eliminar este aire?')">
                                <small>Eliminar</small>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="text-muted">
                    <i class="fas fa-wind fs-1 mb-3 opacity-25"></i>
                    <h4>No hay aires instalados</h4>
                    <p>Al crear un aula, se instalará uno automáticamente.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<script>
    // Script simple para subir/bajar temperatura antes de enviar
    function adjustTemp(id, delta) {
        let input = document.getElementById('temp_input_' + id);
        let val = parseInt(input.value) + delta;
        if (val >= 16 && val <= 30) {
            input.value = val;
            // Opcional: Auto-submit al cambiar (como los focos)
            // input.form.submit(); 
        }
    }
</script>

<style>
    .hover-effect:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .form-check-input:checked {
        background-color: #0dcaf0;
        border-color: #0dcaf0;
    }
</style>
@endsection