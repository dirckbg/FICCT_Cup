@extends('layouts.app')

@section('title', 'Panel de Autoridad Académica - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Panel de Autoridad Académica</h1>
    <p class="page-subtitle">Reportes generales e indicadores clave de rendimiento del Curso Preuniversitario</p>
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
            <span class="stat-label">Postulantes Aprobados</span>
            <span class="stat-value">{{ $stats['aprobados'] }}</span>
        </div>
        <div class="stat-icon success">
            <i class="fas fa-user-check"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Postulantes Reprobados</span>
            <span class="stat-value">{{ $stats['reprobados'] }}</span>
        </div>
        <div class="stat-icon danger">
            <i class="fas fa-user-times"></i>
        </div>
    </div>
</div>

<!-- Authority Aggregates Layout -->
<div class="dashboard-grid dashboard-grid-spaced">
    
    <!-- Report by Career -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-graduation-cap" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Postulantes por Carrera (Primera Opción)</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Carrera</th>
                            <th style="text-align: right;">Cantidad Postulantes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['por_carrera'] as $carrera)
                            <tr>
                                <td><strong>{{ $carrera->nombre_carrera }}</strong></td>
                                <td style="text-align: right;">{{ $carrera->cantidad }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" style="text-align: center; color: var(--slate-light); padding: 1.5rem;">
                                    No hay registros de postulantes por carrera.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Report by Group -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-users" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Distribución por Grupo</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>Código Grupo</th>
                            <th style="text-align: right;">Cantidad Alumnos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['por_grupo'] as $grupo)
                            <tr>
                                <td><strong>{{ $grupo->codigo_grupo }}</strong></td>
                                <td style="text-align: right;">{{ $grupo->cantidad }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" style="text-align: center; color: var(--slate-light); padding: 1.5rem;">
                                    No hay alumnos asignados a grupos en esta gestión.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Authority Quick PDF/Export access -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-pdf" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Reportes Académicos</h3>
    </div>
    <div class="card-body">
        <p style="font-size: 0.9rem; color: var(--slate-light); margin-bottom: 1rem;">
            Acceda al módulo de reportes generales para consultar listas de calificaciones y estados académicos consolidados.
        </p>
        <a href="{{ url('/reportes') }}" class="btn btn-primary">
            <i class="fas fa-file-invoice"></i> Ver Módulo de Reportes
        </a>
    </div>
</div>
@endsection
