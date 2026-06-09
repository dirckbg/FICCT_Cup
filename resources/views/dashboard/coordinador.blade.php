@extends('layouts.app')

@section('title', 'Panel de Coordinación Académica - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Panel de Coordinación Académica</h1>
    <p class="page-subtitle">Organización, monitoreo del personal docente y rendimiento del preuniversitario</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total Postulantes</span>
            <span class="stat-value">{{ $stats['total_postulantes'] }}</span>
        </div>
        <div class="stat-icon info">
            <i class="fas fa-user-graduate"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Grupos Habilitados</span>
            <span class="stat-value">{{ $stats['grupos_habilitados'] }}</span>
        </div>
        <div class="stat-icon primary">
            <i class="fas fa-layer-group"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Docentes Asignados</span>
            <span class="stat-value">{{ $stats['docentes_asignados'] }}</span>
        </div>
        <div class="stat-icon success">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Materias Programadas</span>
            <span class="stat-value">{{ $stats['materias_programadas'] }}</span>
        </div>
        <div class="stat-icon primary">
            <i class="fas fa-book-open"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Aulas Disponibles</span>
            <span class="stat-value">{{ $stats['aulas_disponibles'] }}</span>
        </div>
        <div class="stat-icon info">
            <i class="fas fa-school"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Evaluaciones Registradas</span>
            <span class="stat-value">{{ $stats['evaluaciones_registradas'] }}</span>
        </div>
        <div class="stat-icon warning">
            <i class="fas fa-file-signature"></i>
        </div>
    </div>
</div>

<!-- Coordinator Administrative Cards -->
<div class="dashboard-grid">
    <!-- Academics Control -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tasks" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Control y Planificación</h3>
        </div>
        <div class="card-body">
            <p style="font-size: 0.9rem; color: var(--slate-light); margin-bottom: 1.25rem; line-height: 1.5;">
                Supervisa y gestiona la asignación académica del curso. Puede realizar consultas de postulantes y verificar la carga de notas de los docentes.
            </p>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="{{ url('/postulantes') }}" class="btn btn-secondary" style="justify-content: flex-start;">
                    <i class="fas fa-search"></i> Consultar Postulantes
                </a>
                <a href="{{ url('/reportes') }}" class="btn btn-primary" style="justify-content: flex-start;">
                    <i class="fas fa-file-invoice"></i> Ver Reportes y Estadísticas
                </a>
            </div>
        </div>
    </div>

    <!-- Academics Modules Mock Action -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar-alt" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Horarios y Aulas</h3>
        </div>
        <div class="card-body">
            <p style="font-size: 0.9rem; color: var(--slate-light); margin-bottom: 1.25rem; line-height: 1.5;">
                Configuración de horarios del preuniversitario por cada grupo y asignación de aulas físicas en la facultad.
            </p>
            <a class="btn btn-outline" style="width: 100%;" href="{{ route('grupos.index') }}">
                <i class="fas fa-clock"></i> Administrar Horarios
            </a>
        </div>
    </div>
</div>
@endsection
