@extends('layouts.app')

@section('title', 'Registrar Calificaciones - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Registrar Calificaciones</h1>
    <p class="page-subtitle">Asignar notas parciales a un postulante en una materia del preuniversitario</p>
</div>

<div class="card" style="margin-top: 1.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
    <div class="card-header">
        <h3 class="card-title">Registro de Calificaciones</h3>
    </div>
    <div class="card-body">
        <form action="{{ url('/notas') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="id_postulante" class="form-label">Postulante *</label>
                <select name="id_postulante" id="id_postulante" class="form-control" required>
                    <option value="">Seleccione al postulante...</option>
                    @foreach($postulantes as $postulante)
                        <option value="{{ $postulante->id_postulante }}" {{ $selectedPostulanteId == $postulante->id_postulante ? 'selected' : '' }}>
                            {{ $postulante->ci }} - {{ $postulante->nombres }} {{ $postulante->apellidos }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="id_materia" class="form-label">Materia *</label>
                <select name="id_materia" id="id_materia" class="form-control" required>
                    <option value="">Seleccione la materia...</option>
                    @foreach($materias as $materia)
                        <option value="{{ $materia->id_materia }}" {{ $selectedMateriaId == $materia->id_materia ? 'selected' : '' }}>
                            {{ $materia->nombre_materia }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="border-top: 1px solid var(--gray-border); margin: 1.5rem 0; padding-top: 1rem;">
                <h4 style="font-size: 1rem; color: var(--deep-twilight); margin-bottom: 1rem;">Notas Parciales</h4>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nota1" class="form-label">Nota Parcial 1 (0-100)</label>
                        <input type="number" name="nota1" id="nota1" class="form-control @error('nota1') is-invalid @enderror" value="{{ old('nota1') }}" min="0" max="100" step="0.1">
                        @error('nota1') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="nota2" class="form-label">Nota Parcial 2 (0-100)</label>
                        <input type="number" name="nota2" id="nota2" class="form-control @error('nota2') is-invalid @enderror" value="{{ old('nota2') }}" min="0" max="100" step="0.1">
                        @error('nota2') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="nota3" class="form-label">Nota Parcial 3 (0-100)</label>
                        <input type="number" name="nota3" id="nota3" class="form-control @error('nota3') is-invalid @enderror" value="{{ old('nota3') }}" min="0" max="100" step="0.1">
                        @error('nota3') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem; justify-content: flex-end;">
                <a href="{{ url('/notas') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Calificaciones</button>
            </div>
        </form>
    </div>
</div>
@endsection
