@extends('layouts.app')

@section('title', 'Panel de Docente - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Panel de Docente</h1>
    <p class="page-subtitle">Registro de calificaciones y monitoreo de rendimiento de sus alumnos asignados</p>
</div>

@if(!$docente)
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        No se encontró información del docente en la base de datos asociada a este usuario.
    </div>
@else
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Grupos Asignados</span>
                <span class="stat-value">{{ $stats['grupos_asignados'] }}</span>
            </div>
            <div class="stat-icon primary">
                <i class="fas fa-layer-group"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Postulantes Asignados</span>
                <span class="stat-value">{{ $stats['postulantes_asignados'] }}</span>
            </div>
            <div class="stat-icon info">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Evaluaciones Registradas</span>
                <span class="stat-value">{{ $stats['evaluaciones_registradas'] }}</span>
            </div>
            <div class="stat-icon success">
                <i class="fas fa-check-double"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Notas Pendientes</span>
                <span class="stat-value">{{ $stats['notas_pendientes'] }}</span>
            </div>
            <div class="stat-icon danger">
                <i class="fas fa-exclamation-circle"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Promedio del Grupo</span>
                <span class="stat-value">{{ $stats['promedio_general'] }}</span>
            </div>
            <div class="stat-icon warning">
                <i class="fas fa-award"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Comunicados</span>
                <span class="stat-value">{{ $stats['comunicados_nuevos'] }}</span>
            </div>
            <div class="stat-icon primary">
                <i class="fas fa-bullhorn"></i>
            </div>
        </div>
    </div>

    <!-- Main Grid Content -->
    <div class="dashboard-split">
        
        <!-- Assignments Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-clipboard-list" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Mis Asignaciones Académicas</h3>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="table-clean">
                        <thead>
                            <tr>
                                <th>Grupo</th>
                                <th>Materia</th>
                                <th>Aula</th>
                                <th>Horario</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($asignaciones as $asig)
                                <tr>
                                    <td><strong>{{ $asig->grupo->codigo_grupo ?? 'No asignado' }}</strong></td>
                                    <td>{{ $asig->materia->nombre_materia ?? 'No asignada' }}</td>
                                    <td>{{ $asig->aula->nombre_aula ?? 'No asignada' }}</td>
                                    <td>
                                        @if($asig->horario)
                                            {{ $asig->horario->dia }} ({{ substr($asig->horario->hora_inicio, 0, 5) }} - {{ substr($asig->horario->hora_fin, 0, 5) }})
                                        @else
                                            No asignado
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ url('/notas?materia='.$asig->id_materia) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i> Calificar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; color: var(--slate-light); padding: 2rem;">
                                        No tiene asignaciones académicas vigentes para esta gestión.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Docente Profile & Notices -->
        <div class="dashboard-stack">
            <!-- Profile Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-tie" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Mi Perfil</h3>
                </div>
                <div class="card-body">
                    <div style="text-align: center; margin-bottom: 1rem;">
                        <div class="user-avatar" style="width: 60px; height: 60px; font-size: 1.5rem; margin: 0 auto 0.75rem;">
                            {{ strtoupper(substr($docente->nombre_completo, 0, 1)) }}
                        </div>
                        <h4 style="font-size: 1rem; color: var(--deep-twilight);">{{ $docente->nombre_completo }}</h4>
                        <span style="font-size: 0.8rem; color: var(--slate-light);">{{ $docente->profesion }}</span>
                    </div>
                    <div style="font-size: 0.85rem; display: flex; flex-direction: column; gap: 0.5rem; border-top: 1px solid var(--gray-border); padding-top: 1rem;">
                        <div><strong>CI:</strong> {{ $docente->ci }}</div>
                        <div><strong>Especialidad:</strong> {{ $docente->area_especialidad ?? 'Ninguna' }}</div>
                        <div><strong>Correo:</strong> {{ $docente->correo }}</div>
                        <div><strong>Teléfono:</strong> {{ $docente->telefono ?? 'No registrado' }}</div>
                    </div>
                </div>
            </div>

            <!-- Notices Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bullhorn" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Comunicados CUP</h3>
                </div>
                <div class="card-body" style="font-size: 0.85rem; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="padding: 0.5rem; background-color: var(--gray-bg); border-left: 3px solid var(--bright-teal-blue); border-radius: 4px;">
                        <span style="font-weight: 700; color: var(--deep-twilight);">Cierre de Notas Preuniversitario</span>
                        <p style="margin-top: 0.25rem; color: var(--slate-light); font-size: 0.8rem;">El registro de notas finales del CUP concluye el próximo viernes.</p>
                    </div>
                    <div style="padding: 0.5rem; background-color: var(--gray-bg); border-left: 3px solid var(--turquoise-surf); border-radius: 4px;">
                        <span style="font-weight: 700; color: var(--deep-twilight);">Reunión del Consejo Académico</span>
                        <p style="margin-top: 0.25rem; color: var(--slate-light); font-size: 0.8rem;">Lunes a las 10:00 AM en el auditorio de la FICCT.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endif
@endsection
