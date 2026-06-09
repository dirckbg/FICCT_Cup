@extends('layouts.app')

@section('title', 'Panel de Asistente Académico - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Panel de Asistente Académico</h1>
    <p class="page-subtitle">Registro, búsqueda y revisión de postulantes y requisitos de admisión</p>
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
            <span class="stat-label">Postulantes Registrados</span>
            <span class="stat-value">{{ $stats['registrados'] }}</span>
        </div>
        <div class="stat-icon primary">
            <i class="fas fa-check-circle"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Postulantes Observados</span>
            <span class="stat-value">{{ $stats['observados'] }}</span>
        </div>
        <div class="stat-icon danger">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
    </div>
</div>

<!-- Assist Actions -->
<div class="dashboard-grid dashboard-grid-spaced">
    <!-- Quick Registration Card -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-plus" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Registro Rápido</h3>
        </div>
        <div class="card-body">
            <p style="font-size: 0.9rem; color: var(--slate-light); margin-bottom: 1.25rem; line-height: 1.5;">
                Inscribir un nuevo estudiante al Curso Preuniversitario. Recuerde cargar los datos personales completos y las carreras seleccionadas.
            </p>
            <a href="{{ url('/postulantes/create') }}" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-plus-circle"></i> Inscribir Postulante
            </a>
        </div>
    </div>

    <!-- Search / List Card -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-search" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Búsqueda y Filtros</h3>
        </div>
        <div class="card-body">
            <form action="{{ url('/postulantes') }}" method="GET" style="margin-bottom: 1rem;">
                <div class="form-group" style="margin-bottom: 0.75rem;">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por CI, Nombre o Apellido..." required>
                </div>
                <button type="submit" class="btn btn-secondary" style="width: 100%;">
                    <i class="fas fa-search"></i> Buscar Postulante
                </button>
            </form>
            <a href="{{ url('/postulantes') }}" style="display: block; text-align: center; font-size: 0.85rem; color: var(--bright-teal-blue); font-weight: 600; text-decoration: none;">
                Ver lista completa de postulantes
            </a>
        </div>
    </div>
</div>

<!-- Recent Postulantes Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clock" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Postulantes Registrados Recientemente</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>CI</th>
                        <th>Nombres y Apellidos</th>
                        <th>Primera Opción</th>
                        <th>Segunda Opción</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPostulantes as $postulante)
                        <tr>
                            <td><strong>{{ $postulante->ci }}</strong></td>
                            <td>{{ $postulante->nombres }} {{ $postulante->apellidos }}</td>
                            <td>{{ $postulante->carrera1->nombre_carrera ?? 'No asignada' }}</td>
                            <td>{{ $postulante->carrera2->nombre_carrera ?? 'No asignada' }}</td>
                            <td>
                                <span class="badge 
                                    @if($postulante->estado_postulante === 'REGISTRADO') badge-info 
                                    @elseif($postulante->estado_postulante === 'APROBADO') badge-success
                                    @elseif($postulante->estado_postulante === 'REPROBADO') badge-danger
                                    @else badge-warning @endif">
                                    {{ $postulante->estado_postulante }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ url('/postulantes/'.$postulante->id_postulante) }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--slate-light); padding: 2rem;">
                                No hay postulantes registrados recientemente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
