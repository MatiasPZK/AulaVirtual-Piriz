@extends('layouts.app')

@section('title', 'Agendar Clase')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold" style="color: #5D7B6F;">Agendar Nueva Clase</h2>
            </div>

            <!-- Manejo de Errores (Conflictos de Horario) -->
            @if($errors->any())
                <div class="alert alert-danger shadow-sm border-0 border-start border-danger border-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-light border-0 py-3">
                    <small class="text-muted">Completa los datos para asignar un horario al cronograma escolar.</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('horarios.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            <!-- Selección de Día (Botones de radio estilizados) -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-secondary">Día de la semana</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    @foreach(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'] as $dia)
                                        <input type="radio" class="btn-check" name="dia" id="dia_{{$dia}}" value="{{$dia}}" required 
                                            {{ old('dia') == $dia ? 'checked' : '' }}>
                                        <label class="btn btn-outline-secondary flex-fill" for="dia_{{$dia}}">{{$dia}}</label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Materia y Docente -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Materia</label>
                                <select name="materia_id" class="form-select form-select-lg bg-light border-0" required>
                                    <option value="">Selecciona...</option>
                                    @foreach($materias as $materia)
                                        <option value="{{ $materia->id }}" {{ old('materia_id') == $materia->id ? 'selected' : '' }}>{{ $materia->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Docente</label>
                                <select name="docente_id" class="form-select form-select-lg bg-light border-0" required>
                                    <option value="">Selecciona...</option>
                                    @foreach($docentes as $docente)
                                        <option value="{{ $docente->id }}" {{ old('docente_id') == $docente->id ? 'selected' : '' }}>{{ $docente->nombre }} {{ $docente->apellido }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <hr class="text-muted opacity-25">
                            </div>

                            <!-- Aula y Horas -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">Aula</label>
                                <select name="aula_id" class="form-select bg-light border-0" required>
                                    <option value="">Selecciona...</option>
                                    @foreach($aulas as $aula)
                                        <option value="{{ $aula->id }}" {{ old('aula_id') == $aula->id ? 'selected' : '' }}>{{ $aula->nombre }} (Cap: {{ $aula->capacidad }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">Hora Inicio</label>
                                <input type="time" name="hora_inicio" class="form-control bg-light border-0" value="{{ old('hora_inicio') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary">Hora Fin</label>
                                <input type="time" name="hora_fin" class="form-control bg-light border-0" value="{{ old('hora_fin') }}" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-primary btn-lg text-white" style="background-color: #5D7B6F; border:none;">
                                <i class="fas fa-save me-2"></i> Guardar Horario
                            </button>
                            <a href="{{ route('horarios.index') }}" class="btn btn-link text-muted text-decoration-none">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection