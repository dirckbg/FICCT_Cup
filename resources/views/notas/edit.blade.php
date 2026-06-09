@extends('layouts.app')

@section('title', 'Modificar Calificaciones - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Modificar Calificaciones</h1>
    <p class="page-subtitle">Actualizar notas de {{ $nota->postulante->nombres }} {{ $nota->postulante->apellidos }} en {{ $nota->materia->nombre_materia }}</p>
</div>

<div class="card" style="margin-top: 1.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
    <div class="card-header">
        <h3 class="card-title">Edición de Calificaciones</h3>
    </div>
    <div class="card-body">
        <form action="{{ url('/notas/'.$nota->id_nota) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="detail-grid" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--gray-border); padding-bottom: 1rem;">
                <div class="detail-item">
                    <span class="detail-label">Postulante</span>
                    <span class="detail-value"><strong>{{ $nota->postulante->ci }}</strong> - {{ $nota->postulante->nombres }} {{ $nota->postulante->apellidos }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Materia</span>
                    <span class="detail-value">{{ $nota->materia->nombre_materia }}</span>
                </div>
            </div>

            <h4 style="font-size: 1rem; color: var(--deep-twilight); margin-bottom: 1rem;">Notas Parciales</h4>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nota1" class="form-label">Nota Parcial 1</label>
                    <input type="number" name="nota1" id="nota1" class="form-control @error('nota1') is-invalid @enderror" value="{{ old('nota1', $nota->nota1) }}" min="0" max="100" step="0.1">
                    @error('nota1') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="nota2" class="form-label">Nota Parcial 2</label>
                    <input type="number" name="nota2" id="nota2" class="form-control @error('nota2') is-invalid @enderror" value="{{ old('nota2', $nota->nota2) }}" min="0" max="100" step="0.1">
                    @error('nota2') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="nota3" class="form-label">Nota Parcial 3</label>
                    <input type="number" name="nota3" id="nota3" class="form-control @error('nota3') is-invalid @enderror" value="{{ old('nota3', $nota->nota3) }}" min="0" max="100" step="0.1">
                    @error('nota3') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="background-color: var(--gray-bg); padding: 1rem; border-radius: 8px; border: 1px solid var(--gray-border); margin: 1.5rem 0; font-size: 0.9rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Promedio Actual en Base de Datos:</span>
                    <strong>{{ $nota->promedio ?? '0.00' }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Estado Académico Actual:</span>
                    <span class="badge @if($nota->estado === 'APROBADO') badge-success @else badge-danger @endif">{{ $nota->estado ?? 'REPROBADO' }}</span>
                </div>
                <p style="font-size: 0.75rem; color: var(--slate-light); margin-top: 0.75rem; font-style: italic;">
                    * El promedio y el estado se recalculan en la base de datos automáticamente al guardar las notas.
                </p>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem; justify-content: flex-end;">
                <a href="{{ url('/notas') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
@endsection
