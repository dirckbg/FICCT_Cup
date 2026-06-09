@extends('layouts.app')

@section('title', 'Perfil de Usuario - Sistema CUP FICCT')

@section('content')
<div class="page-title-section" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 class="page-title">Perfil de Usuario</h1>
        <p class="page-subtitle">Detalles de la cuenta de {{ $usuario->nombre_completo }}</p>
    </div>
    <a href="{{ url('/usuarios') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver a la Lista
    </a>
</div>

<div class="dashboard-split">
    
    <!-- User Information Card -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-circle" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Información de la Cuenta</h3>
        </div>
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Nombre Completo</span>
                    <span class="detail-value">{{ $usuario->nombre_completo }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nombre de Usuario</span>
                    <span class="detail-value"><code>{{ $usuario->usuario }}</code></span>
                </div>
                <div class="detail-item" style="grid-column: span 2;">
                    <span class="detail-label">Correo Electrónico</span>
                    <span class="detail-value">{{ $usuario->correo }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Estado de la Cuenta</span>
                    <span class="detail-value">
                        <span class="badge @if($usuario->estado) badge-success @else badge-danger @endif">
                            {{ $usuario->estado ? 'ACTIVO' : 'INACTIVO' }}
                        </span>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Fecha de Creación</span>
                    <span class="detail-value">{{ date('d/m/Y H:i', strtotime($usuario->fecha_creacion)) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Última Actualización</span>
                    <span class="detail-value">{{ date('d/m/Y H:i', strtotime($usuario->fecha_actualizacion)) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Assignment and Settings -->
    <div class="dashboard-stack">
        
        <!-- Role Assign Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-shield" style="margin-right: 0.5rem; color: var(--bright-teal-blue);"></i> Asignación de Rol</h3>
            </div>
            <div class="card-body">
                <form action="{{ url('/usuarios/'.$usuario->id_usuario.'/role') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="id_rol" class="form-label">Rol del Usuario</label>
                        <select name="id_rol" id="id_rol" class="form-control" required>
                            @foreach($roles as $role)
                                <option value="{{ $role->id_rol }}" {{ $usuario->id_rol == $role->id_rol ? 'selected' : '' }}>
                                    {{ $role->nombre_rol }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-save"></i> Guardar Rol
                    </button>
                </form>
            </div>
        </div>

        <!-- Account Actions Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Acciones del Usuario</h3>
            </div>
            <div class="card-body" style="display: flex; flex-direction: column; gap: 0.75rem;">
                <form action="{{ url('/usuarios/'.$usuario->id_usuario.'/toggle') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn @if($usuario->estado) btn-danger @else btn-success @endif" style="width: 100%;">
                        @if($usuario->estado)
                            <i class="fas fa-user-slash"></i> Desactivar Cuenta
                        @else
                            <i class="fas fa-user-check"></i> Activar Cuenta
                        @endif
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
