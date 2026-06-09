@extends('layouts.app')

@section('title', 'Reportes del Sistema - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Centro de Reportes Académicos</h1>
    <p class="page-subtitle">Visualización de reportes generales e indicadores obtenidos a partir de las vistas oficiales de base de datos</p>
</div>

<!-- Report selector tabs -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header" style="border-bottom: none; background-color: var(--gray-bg); padding: 0.5rem 1rem;">
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            
            <a href="{{ url('/reportes?tipo=postulantes') }}" class="btn @if($tipo === 'postulantes') btn-primary @else btn-secondary @endif btn-sm" style="font-size: 0.85rem;">
                <i class="fas fa-list-ul"></i> Lista de Postulantes
            </a>
            
            <a href="{{ url('/reportes?tipo=notas') }}" class="btn @if($tipo === 'notas') btn-primary @else btn-secondary @endif btn-sm" style="font-size: 0.85rem;">
                <i class="fas fa-marker"></i> Lista de Notas
            </a>
            
            <a href="{{ url('/reportes?tipo=aprobados') }}" class="btn @if($tipo === 'aprobados') btn-primary @else btn-secondary @endif btn-sm" style="font-size: 0.85rem;">
                <i class="fas fa-user-check"></i> Aprobados
            </a>
            
            <a href="{{ url('/reportes?tipo=reprobados') }}" class="btn @if($tipo === 'reprobados') btn-primary @else btn-secondary @endif btn-sm" style="font-size: 0.85rem;">
                <i class="fas fa-user-times"></i> Reprobados
            </a>
            
            <a href="{{ url('/reportes?tipo=carrera') }}" class="btn @if($tipo === 'carrera') btn-primary @else btn-secondary @endif btn-sm" style="font-size: 0.85rem;">
                <i class="fas fa-graduation-cap"></i> Postulantes por Carrera
            </a>

        </div>
    </div>

    <!-- Career Filter (Only shown if career report type is active) -->
    @if($tipo === 'carrera')
        <div class="card-body" style="border-top: 1px solid var(--gray-border); background-color: var(--white); padding: 1rem 1.5rem;">
            <form action="{{ url('/reportes') }}" method="GET" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <input type="hidden" name="tipo" value="carrera">
                <div style="min-width: 280px;">
                    <select name="carrera" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Seleccione una Carrera --</option>
                        @foreach($carreras as $c)
                            <option value="{{ $c->nombre_carrera }}" {{ $carreraNombre === $c->nombre_carrera ? 'selected' : '' }}>
                                {{ $c->nombre_carrera }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filtrar</button>
                </div>
            </form>
        </div>
    @endif
</div>

<!-- Report Results Card -->
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 class="card-title">
            @if($tipo === 'postulantes') Reporte: Lista Completa de Postulantes
            @elseif($tipo === 'notas') Reporte: Listado de Notas y Rendimiento
            @elseif($tipo === 'aprobados') Reporte: Postulantes Aprobados
            @elseif($tipo === 'reprobados') Reporte: Postulantes Reprobados
            @elseif($tipo === 'carrera') Reporte: Postulantes por Carrera ({{ $carreraNombre ?? 'Todas' }})
            @endif
        </h3>
        
        <button class="btn btn-outline btn-sm" onclick="window.print()">
            <i class="fas fa-print"></i> Imprimir Reporte
        </button>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            
            @if($tipo === 'notas')
                <!-- Table for grades -->
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>CI</th>
                            <th>Postulante</th>
                            <th>Materia</th>
                            <th style="text-align: center;">Nota 1</th>
                            <th style="text-align: center;">Nota 2</th>
                            <th style="text-align: center;">Nota 3</th>
                            <th style="text-align: center;">Promedio</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                            <tr>
                                <td><strong>{{ $row->ci }}</strong></td>
                                <td>{{ $row->postulante }}</td>
                                <td>{{ $row->nombre_materia }}</td>
                                <td style="text-align: center;">{{ $row->nota1 ?? '-' }}</td>
                                <td style="text-align: center;">{{ $row->nota2 ?? '-' }}</td>
                                <td style="text-align: center;">{{ $row->nota3 ?? '-' }}</td>
                                <td style="text-align: center;"><strong>{{ $row->promedio ?? '-' }}</strong></td>
                                <td>
                                    <span class="badge @if($row->estado === 'APROBADO') badge-success @else badge-danger @endif">
                                        {{ $row->estado }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--slate-light); padding: 2rem;">
                                    No se encontraron calificaciones para mostrar en este reporte.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <!-- Table for applicants lists -->
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th>CI</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                            <th>Primera Opción</th>
                            <th>Segunda Opción</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                            <tr>
                                <td><strong>{{ $row->ci }}</strong></td>
                                <td>{{ $row->nombres }}</td>
                                <td>{{ $row->apellidos }}</td>
                                <td>{{ $row->correo ?? 'N/A' }}</td>
                                <td>{{ $row->telefono ?? 'N/A' }}</td>
                                <td>{{ $row->ciudad ?? 'N/A' }}</td>
                                <td>{{ $row->carrera_primera_opcion }}</td>
                                <td>{{ $row->carrera_segunda_opcion ?? 'Ninguna' }}</td>
                                <td>
                                    <span class="badge 
                                        @if($row->estado_postulante === 'REGISTRADO') badge-info 
                                        @elseif($row->estado_postulante === 'APROBADO') badge-success
                                        @elseif($row->estado_postulante === 'REPROBADO') badge-danger
                                        @else badge-warning @endif">
                                        {{ $row->estado_postulante }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align: center; color: var(--slate-light); padding: 2rem;">
                                    No se encontraron registros de postulantes para mostrar en este reporte.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif

        </div>
    </div>
</div>
@endsection
