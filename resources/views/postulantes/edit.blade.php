@extends('layouts.app')

@section('title', 'Modificar Postulante - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Modificar Postulante</h1>
    <p class="page-subtitle">Editar la postulación de {{ $postulante->nombres }} {{ $postulante->apellidos }}</p>
</div>

<div class="card" style="margin-top: 1.5rem; max-width: 800px; margin-left: auto; margin-right: auto;">
    <div class="card-header">
        <h3 class="card-title">Datos Personales y Postulación</h3>
    </div>
    <div class="card-body">
        <form action="{{ url('/postulantes/'.$postulante->id_postulante) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label for="ci" class="form-label">Cédula de Identidad (CI) *</label>
                    <input type="text" name="ci" id="ci" class="form-control @error('ci') is-invalid @enderror" value="{{ old('ci', $postulante->ci) }}" required>
                    @error('ci') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="nombres" class="form-label">Nombres *</label>
                    <input type="text" name="nombres" id="nombres" class="form-control @error('nombres') is-invalid @enderror" value="{{ old('nombres', $postulante->nombres) }}" required>
                    @error('nombres') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="apellidos" class="form-label">Apellidos *</label>
                    <input type="text" name="apellidos" id="apellidos" class="form-control @error('apellidos') is-invalid @enderror" value="{{ old('apellidos', $postulante->apellidos) }}" required>
                    @error('apellidos') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento *</label>
                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror" value="{{ old('fecha_nacimiento', $postulante->fecha_nacimiento) }}" required>
                    @error('fecha_nacimiento') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="sexo" class="form-label">Sexo *</label>
                    <select name="sexo" id="sexo" class="form-control @error('sexo') is-invalid @enderror" required>
                        <option value="">Seleccione...</option>
                        <option value="M" {{ old('sexo', $postulante->sexo) === 'M' ? 'selected' : '' }}>Masculino</option>
                        <option value="F" {{ old('sexo', $postulante->sexo) === 'F' ? 'selected' : '' }}>Femenino</option>
                    </select>
                    @error('sexo') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="telefono" class="form-label">Teléfono / Celular</label>
                    <input type="text" name="telefono" id="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $postulante->telefono) }}">
                    @error('telefono') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="correo" class="form-label">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo', $postulante->correo) }}">
                    @error('correo') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" id="ciudad" class="form-control @error('ciudad') is-invalid @enderror" value="{{ old('ciudad', $postulante->ciudad) }}">
                    @error('ciudad') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="direccion" class="form-label">Dirección de Domicilio</label>
                <input type="text" name="direccion" id="direccion" class="form-control @error('direccion') is-invalid @enderror" value="{{ old('direccion', $postulante->direccion) }}">
                @error('direccion') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="colegio_procedencia" class="form-label">Colegio de Procedencia</label>
                    <input type="text" name="colegio_procedencia" id="colegio_procedencia" class="form-control @error('colegio_procedencia') is-invalid @enderror" value="{{ old('colegio_procedencia', $postulante->colegio_procedencia) }}">
                    @error('colegio_procedencia') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="estado_postulante" class="form-label">Estado del Postulante *</label>
                    <select name="estado_postulante" id="estado_postulante" class="form-control @error('estado_postulante') is-invalid @enderror" required>
                        <option value="REGISTRADO" {{ old('estado_postulante', $postulante->estado_postulante) === 'REGISTRADO' ? 'selected' : '' }}>REGISTRADO</option>
                        <option value="OBSERVADO" {{ old('estado_postulante', $postulante->estado_postulante) === 'OBSERVADO' ? 'selected' : '' }}>OBSERVADO</option>
                        <option value="APROBADO" {{ old('estado_postulante', $postulante->estado_postulante) === 'APROBADO' ? 'selected' : '' }}>APROBADO</option>
                        <option value="REPROBADO" {{ old('estado_postulante', $postulante->estado_postulante) === 'REPROBADO' ? 'selected' : '' }}>REPROBADO</option>
                    </select>
                    @error('estado_postulante') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row" style="border-top: 1px solid var(--gray-border); padding-top: 1.5rem; margin-top: 1rem;">
                <div class="form-group">
                    <label for="id_carrera_primera_opcion" class="form-label">Carrera de Primera Opción *</label>
                    <select name="id_carrera_primera_opcion" id="id_carrera_primera_opcion" class="form-control @error('id_carrera_primera_opcion') is-invalid @enderror" required>
                        <option value="">Seleccione carrera...</option>
                        @foreach($carreras as $carrera)
                            <option value="{{ $carrera->id_carrera }}" {{ old('id_carrera_primera_opcion', $postulante->id_carrera_primera_opcion) == $carrera->id_carrera ? 'selected' : '' }}>
                                {{ $carrera->nombre_carrera }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_carrera_primera_opcion') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="id_carrera_segunda_opcion" class="form-label">Carrera de Segunda Opción</label>
                    <select name="id_carrera_segunda_opcion" id="id_carrera_segunda_opcion" class="form-control @error('id_carrera_segunda_opcion') is-invalid @enderror">
                        <option value="">Ninguna...</option>
                        @foreach($carreras as $carrera)
                            <option value="{{ $carrera->id_carrera }}" {{ old('id_carrera_segunda_opcion', $postulante->id_carrera_segunda_opcion) == $carrera->id_carrera ? 'selected' : '' }}>
                                {{ $carrera->nombre_carrera }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_carrera_segunda_opcion') <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem; justify-content: flex-end;">
                <a href="{{ url('/postulantes/'.$postulante->id_postulante) }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
@endsection
