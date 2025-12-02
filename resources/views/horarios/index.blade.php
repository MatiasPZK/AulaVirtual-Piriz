@extends('layouts.app')

@section('title', 'Cronograma de Clases')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #5D7B6F;">📅 Horarios y Clases</h2>
            <p class="text-muted mb-0">Organización semanal de aulas y materias.</p>
        </div>
        <a href="{{ route('horarios.create') }}" class="btn btn-primary shadow-sm" style="background-color: #5D7B6F; border:none;">
            <i class="fas fa-plus me-2"></i> Nueva Clase
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 border-start border-success border-4 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Contenedor del Calendario (Scroll horizontal en pantallas pequeñas) -->
    <div class="table-responsive">
        <div class="d-flex gap-3 pb-3" style="min-width: 1000px;">
            
            @php
                // Definimos los días y la paleta de colores para cada columna
                $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
                $colores = [
                    'Lunes' => 'border-primary',
                    'Martes' => 'border-success',
                    'Miércoles' => 'border-warning',
                    'Jueves' => 'border-info',
                    'Viernes' => 'border-danger'
                ];
                $bgEncabezados = [
                    'Lunes' => 'bg-primary bg-opacity-10 text-primary',
                    'Martes' => 'bg-success bg-opacity-10 text-success',
                    'Miércoles' => 'bg-warning bg-opacity-10 text-warning',
                    'Jueves' => 'bg-info bg-opacity-10 text-info',
                    'Viernes' => 'bg-danger bg-opacity-10 text-danger'
                ];
            @endphp

            @foreach($dias as $dia)
                <!-- Cada columna representa un día de la semana -->
                <div class="flex-fill" style="min-width: 180px;">
                    <!-- Encabezado del Día -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body text-center py-2 {{ $bgEncabezados[$dia] }} rounded">
                            <h5 class="fw-bold mb-0">{{ $dia }}</h5>
                        </div>
                    </div>

                    <!-- Lista de Clases del Día -->
                    <div class="d-flex flex-column gap-3">
                        @forelse($horariosPorDia[$dia] ?? [] as $horario)
                            <!-- Tarjeta de Clase -->
                            <div class="card border-0 shadow-sm border-start border-4 {{ $colores[$dia] }} hover-scale">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <!-- Horario -->
                                        <span class="badge bg-light text-dark border">
                                            <i class="fas fa-clock me-1 text-muted"></i>
                                            {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                        </span>
                                        
                                        <!-- Botón eliminar discreto -->
                                        <form action="{{ route('horarios.destroy', $horario->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-link text-muted p-0" style="font-size: 0.8rem;" onclick="return confirm('¿Borrar esta clase?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <h6 class="fw-bold text-dark mb-1">{{ $horario->materia->nombre ?? 'Sin Materia' }}</h6>
                                    
                                    <!-- Aula -->
                                    <div class="d-flex align-items-center text-muted small mb-1">
                                        <i class="fas fa-chalkboard me-2"></i> 
                                        Aula: {{ $horario->aula->nombre ?? 'N/A' }}
                                    </div>
                                    <!-- Docente -->
                                    <div class="d-flex align-items-center text-muted small">
                                        <i class="fas fa-user-tie me-2"></i> 
                                        {{ $horario->docente->nombre ?? 'N/A' }} {{ $horario->docente->apellido ?? '' }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <!-- Mensaje si no hay clases ese día -->
                            <div class="text-center py-4 text-muted opacity-50 border rounded-3 border-dashed">
                                <small>Sin clases</small>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>

<style>
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: translateY(-3px); }
    .border-dashed { border-style: dashed !important; }
</style>
@endsection