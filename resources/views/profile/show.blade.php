@extends('layouts.app')

@section('title', 'Mi Perfil - Sistema CUP FICCT')

@section('content')
@php
    $isAdmin = ($user->rol->nombre_rol ?? null) === 'Administrador';
    $photoUrl = $user->foto_perfil
        ? asset('storage/'.$user->foto_perfil)
        : null;
@endphp

<div class="page-title-section">
    <h1 class="page-title">Mi Perfil</h1>
    <p class="page-subtitle">
        {{ $isAdmin ? 'Actualiza tu informacion personal y foto de perfil.' : 'Puedes actualizar tu foto de perfil.' }}
    </p>
</div>

<div class="dashboard-split">
    <section class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-camera"></i> Foto de Perfil</h3>
        </div>
        <div class="card-body" style="text-align:center;">
            @if($photoUrl)
                <img src="{{ $photoUrl }}" alt="{{ $user->nombre_completo }}" style="width:140px;height:140px;border-radius:50%;object-fit:cover;margin:0 auto 1rem;border:4px solid #caf0f8;">
            @else
                <div class="user-avatar" style="width:140px;height:140px;font-size:3rem;margin:0 auto 1rem;">
                    {{ strtoupper(substr($user->nombre_completo ?? 'U', 0, 1)) }}
                </div>
            @endif

            <h3>{{ $user->nombre_completo }}</h3>
            <p style="color:#64748b;margin-bottom:1rem;">{{ $user->correo }}</p>

            <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group" style="text-align:left;">
                    <label class="form-label" for="foto_perfil">Nueva foto</label>
                    <input class="form-control" id="foto_perfil" name="foto_perfil" type="file" accept=".jpg,.jpeg,.png,.webp" required>
                    <small>JPG, PNG o WEBP. Maximo 4 MB.</small>
                </div>
                <button class="btn btn-primary" type="submit" style="width:100%;">
                    <i class="fas fa-upload"></i> Actualizar Foto
                </button>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-id-card"></i> Informacion Personal</h3>
        </div>
        <div class="card-body">
            @if($isAdmin)
                <form action="{{ route('profile.information.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="detail-grid">
                        <div class="form-group">
                            <label class="form-label">Nombre completo</label>
                            <input class="form-control" name="nombre_completo" value="{{ old('nombre_completo', $user->nombre_completo) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Correo electronico</label>
                            <input class="form-control" name="correo" type="email" value="{{ old('correo', $user->correo) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Cedula de identidad</label>
                            <input class="form-control" name="ci" value="{{ old('ci', $user->ci) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Telefono</label>
                            <input class="form-control" name="telefono" value="{{ old('telefono', $user->telefono) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Genero</label>
                            <select class="form-control" name="genero">
                                <option value="">No especificado</option>
                                @foreach(['Masculino', 'Femenino', 'Otro'] as $genero)
                                    <option value="{{ $genero }}" @selected(old('genero', $user->genero) === $genero)>{{ $genero }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </form>
            @else
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">Nombre Completo</span>
                        <span class="detail-value">{{ $user->nombre_completo }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Correo Electronico</span>
                        <span class="detail-value">{{ $user->correo }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Rol</span>
                        <span class="detail-value">{{ $user->rol->nombre_rol ?? 'Usuario' }}</span>
                    </div>
                </div>
                <div class="alert alert-info" style="margin-top:1rem;">
                    Solo el administrador puede modificar informacion personal. Puedes actualizar tu foto desde esta pantalla.
                </div>
            @endif
        </div>
    </section>
</div>

@endsection
