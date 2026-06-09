@extends('layouts.app')

@section('title', 'Detalle de Postulante - Sistema CUP FICCT')

@section('content')
<div class="page-title-section" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 class="page-title">Detalle de Postulante</h1>
        <p class="page-subtitle">Expediente completo de {{ $postulante->nombres }} {{ $postulante->apellidos }}</p>
    </div>
    <div class="page-actions">
        <a href="{{ url('/postulantes') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a la Lista
        </a>
        @if(auth()->user()->rol->nombre_rol === 'Administrador' || auth()->user()->rol->nombre_rol === 'Asistente Académico')
            <a href="{{ url('/postulantes/'.$postulante->id_postulante.'/edit') }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Editar Datos
            </a>
        @endif
    </div>
</div>

<div class="dashboard-split">
    
    <!-- Left Column: Personal info & Grades -->
    <div class="dashboard-stack">
        
        <!-- Personal Info Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-id-card" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Información Personal</h3>
            </div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">Nombres</span>
                        <span class="detail-value">{{ $postulante->nombres }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Apellidos</span>
                        <span class="detail-value">{{ $postulante->apellidos }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Cédula de Identidad (CI)</span>
                        <span class="detail-value">{{ $postulante->ci }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Fecha de Nacimiento</span>
                        <span class="detail-value">{{ date('d/m/Y', strtotime($postulante->fecha_nacimiento)) }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Sexo</span>
                        <span class="detail-value">{{ $postulante->sexo === 'M' ? 'Masculino' : 'Femenino' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Teléfono</span>
                        <span class="detail-value">{{ $postulante->telefono ?? 'No registrado' }}</span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Correo Electrónico</span>
                        <span class="detail-value">{{ $postulante->correo ?? 'No registrado' }}</span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Dirección</span>
                        <span class="detail-value">{{ $postulante->direccion ?? 'No registrada' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Colegio de Procedencia</span>
                        <span class="detail-value">{{ $postulante->colegio_procedencia ?? 'No registrado' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Ciudad</span>
                        <span class="detail-value">{{ $postulante->ciudad ?? 'No registrada' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grades Card -->
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3 class="card-title"><i class="fas fa-file-signature" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Calificaciones del Postulante</h3>
                <a href="{{ url('/notas?search='.$postulante->ci) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-marker"></i> Administrar Notas
                </a>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="table-clean">
                        <thead>
                            <tr>
                                <th>Materia</th>
                                <th>Nota 1</th>
                                <th>Nota 2</th>
                                <th>Nota 3</th>
                                <th>Promedio</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notas as $nota)
                                <tr>
                                    <td><strong>{{ $nota->materia->nombre_materia ?? 'Materia' }}</strong></td>
                                    <td>{{ $nota->nota1 ?? '-' }}</td>
                                    <td>{{ $nota->nota2 ?? '-' }}</td>
                                    <td>{{ $nota->nota3 ?? '-' }}</td>
                                    <td><strong>{{ $nota->promedio ?? '-' }}</strong></td>
                                    <td>
                                        <span class="badge @if($nota->estado === 'APROBADO') badge-success @else badge-danger @endif">
                                            {{ $nota->estado }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; color: var(--slate-light); padding: 2rem;">
                                        No se registran calificaciones todavía para este postulante.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Right Column: Status, Enrollment & Requirements Checklist -->
    <div class="dashboard-stack">
        
        <!-- Status & Group Assign Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Estado de Admisión</h3>
            </div>
            <div class="card-body" style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <span class="detail-label">Estado de Admisión</span>
                    <div style="margin-top: 0.25rem;">
                        <span class="badge 
                            @if($postulante->estado_postulante === 'REGISTRADO') badge-info 
                            @elseif($postulante->estado_postulante === 'APROBADO') badge-success
                            @elseif($postulante->estado_postulante === 'REPROBADO') badge-danger
                            @else badge-warning @endif" style="font-size: 1rem; padding: 0.4rem 0.8rem;">
                            {{ $postulante->estado_postulante }}
                        </span>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--gray-border); padding-top: 1rem;">
                    <span class="detail-label">Carrera de Primera Opción</span>
                    <div class="detail-value" style="font-weight: 600; color: var(--deep-twilight); margin-top: 0.25rem;">
                        {{ $postulante->carrera1->nombre_carrera ?? 'No asignada' }}
                    </div>
                </div>

                <div style="border-top: 1px solid var(--gray-border); padding-top: 1rem;">
                    <span class="detail-label">Carrera de Segunda Opción</span>
                    <div class="detail-value" style="color: var(--slate-light); margin-top: 0.25rem;">
                        {{ $postulante->carrera2->nombre_carrera ?? 'Ninguna' }}
                    </div>
                </div>

                <div style="border-top: 1px solid var(--gray-border); padding-top: 1rem;">
                    <span class="detail-label">Grupo del CUP asignado</span>
                    <div class="detail-value" style="font-size: 1.1rem; font-weight: 700; color: var(--bright-teal-blue); margin-top: 0.25rem;">
                        {{ $grupo->codigo_grupo ?? 'Sin Asignar' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrollment status Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Expediente de Matrícula</h3>
            </div>
            <div class="card-body">
                @if($inscripcion)
                    <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.85rem;">
                        <div><strong>Gestión:</strong> {{ $inscripcion->gestion }}</div>
                        <div>
                            <strong>Estado Pago:</strong>
                            <span class="badge @if($inscripcion->estado_pago === 'PAGADO') badge-success @else badge-warning @endif">
                                {{ $inscripcion->estado_pago }}
                            </span>
                        </div>
                        <div><strong>Nro. Comprobante:</strong> {{ $inscripcion->comprobante_pago ?? 'No registrado' }}</div>
                        <div><strong>Fecha Matrícula:</strong> {{ date('d/m/Y H:i', strtotime($inscripcion->fecha_inscripcion)) }}</div>
                    </div>
                @else
                    <p style="font-size: 0.85rem; color: var(--slate-light); text-align: center;">No hay matrícula activa.</p>
                @endif
            </div>
        </div>

        <!-- Requirements checklist Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file-check" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Control de Requisitos</h3>
            </div>
            <div class="card-body" style="padding: 0;">
                <ul style="list-style: none;">
                    @forelse($requisitos as $req)
                        <li style="padding: 1rem; border-bottom: 1px solid var(--gray-border); font-size: 0.85rem;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                                <span style="font-weight: 600; color: var(--deep-twilight);">
                                    {{ $req->nombre_requisito }}
                                    @if($req->obligatorio) <span style="color: var(--danger);">*</span> @endif
                                </span>
                                <span class="badge @if($req->entregado) badge-success @else badge-warning @endif">
                                    {{ $req->entregado ? 'Entregado' : 'Faltante' }}
                                </span>
                            </div>

                            @if(auth()->user()->rol->nombre_rol === 'Administrador' || auth()->user()->rol->nombre_rol === 'Asistente Académico')
                                <form action="{{ url('/postulantes/'.$postulante->id_postulante.'/requisitos') }}" method="POST" style="margin-top: 0.5rem; background: var(--gray-bg); padding: 0.5rem; border-radius: 6px; border: 1px solid var(--gray-border);">
                                    @csrf
                                    <input type="hidden" name="id_requisito_pivot" value="{{ $req->id_postulante_requisito }}">
                                    
                                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                        <input type="checkbox" name="entregado" value="1" id="chk_{{ $req->id_postulante_requisito }}" {{ $req->entregado ? 'checked' : '' }} onchange="this.form.submit()">
                                        <label for="chk_{{ $req->id_postulante_requisito }}" style="font-size: 0.75rem; font-weight: 600;">¿Entregado?</label>
                                    </div>
                                    
                                    <div style="display: flex; gap: 0.25rem; margin-top: 0.25rem;">
                                        <input type="text" name="observacion" class="form-control" placeholder="Observación..." value="{{ $req->observacion }}" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; height: auto;">
                                        <button type="submit" class="btn btn-primary btn-sm" style="padding: 0.25rem 0.5rem;"><i class="fas fa-save"></i></button>
                                    </div>
                                </form>
                            @else
                                <div style="font-size: 0.75rem; color: var(--slate-light); margin-top: 0.25rem;">
                                    <strong>Obs:</strong> {{ $req->observacion ?? 'Ninguna' }}
                                </div>
                            @endif
                        </li>
                    @empty
                        <li style="padding: 1rem; text-align: center; color: var(--slate-light);">
                            No se configuraron requisitos de admisión para este postulante.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

    </div>

</div>
@endsection
