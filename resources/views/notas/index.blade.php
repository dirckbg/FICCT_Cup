@extends('layouts.app')

@section('title', 'Registro de Calificaciones - Sistema CUP FICCT')

@section('content')
<div class="page-title-section" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 class="page-title">Registro de Calificaciones</h1>
        <p class="page-subtitle">Administración de notas parciales y promedios finales del CUP</p>
    </div>
    <a href="{{ url('/notas/create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Registrar Nueva Nota
    </a>
</div>

<!-- Filters Card -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-body">
        <form action="{{ url('/notas') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div style="flex: 2; min-width: 250px;">
                <input type="text" name="search" class="form-control" placeholder="Buscar por CI, Nombres o Apellidos del postulante..." value="{{ $search }}">
            </div>
            <div style="flex: 1; min-width: 200px;">
                <select name="materia" class="form-control">
                    <option value="">Todas las Materias...</option>
                    @foreach($materias as $mat)
                        <option value="{{ $mat->id_materia }}" {{ $materiaId == $mat->id_materia ? 'selected' : '' }}>
                            {{ $mat->nombre_materia }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
                @if($search || $materiaId)
                    <a href="{{ url('/notas') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Limpiar
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Data Table Card -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Historial de Calificaciones Registradas</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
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
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notas as $nt)
                        <tr>
                            <td><strong>{{ $nt->postulante->ci ?? 'N/A' }}</strong></td>
                            <td>{{ $nt->postulante->nombres ?? '' }} {{ $nt->postulante->apellidos ?? '' }}</td>
                            <td>{{ $nt->materia->nombre_materia ?? '' }}</td>
                            <td style="text-align: center;">{{ $nt->nota1 ?? '-' }}</td>
                            <td style="text-align: center;">{{ $nt->nota2 ?? '-' }}</td>
                            <td style="text-align: center;">{{ $nt->nota3 ?? '-' }}</td>
                            <td style="text-align: center;"><strong>{{ $nt->promedio ?? '-' }}</strong></td>
                            <td>
                                <span class="badge @if($nt->estado === 'APROBADO') badge-success @else badge-danger @endif">
                                    {{ $nt->estado }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ url('/notas/'.$nt->id_nota.'/edit') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; color: var(--slate-light); padding: 3rem;">
                                No se encontraron calificaciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination Link -->
<div style="margin-top: 1.5rem; display: flex; justify-content: center;">
    {{ $notas->appends(['search' => $search, 'materia' => $materiaId])->links() }}
</div>
@endsection
