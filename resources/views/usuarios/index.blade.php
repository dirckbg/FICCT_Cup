@extends('layouts.app')

@section('title', 'Gestión de Usuarios - Sistema CUP FICCT')

@section('content')
<div class="page-title-section">
    <h1 class="page-title">Gestión de Usuarios</h1>
    <p class="page-subtitle">Administración de cuentas de acceso, roles y estados de actividad de la plataforma</p>
</div>

<!-- Search Form Card -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-body">
        <form action="{{ url('/usuarios') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 250px;">
                <input type="text" name="search" class="form-control" placeholder="Buscar por Nombre, Nombre de Usuario o Correo..." value="{{ $search }}">
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Buscar
                </button>
                @if($search)
                    <a href="{{ url('/usuarios') }}" class="btn btn-secondary">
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
        <h3 class="card-title">Listado de Usuarios</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Usuario</th>
                        <th>Correo Electrónico</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usr)
                        <tr>
                            <td><strong>{{ $usr->nombre_completo }}</strong></td>
                            <td><code>{{ $usr->usuario }}</code></td>
                            <td>{{ $usr->correo }}</td>
                            <td>{{ $usr->rol->nombre_rol ?? 'Sin Rol' }}</td>
                            <td>
                                <span class="badge @if($usr->estado) badge-success @else badge-danger @endif">
                                    {{ $usr->estado ? 'ACTIVO' : 'INACTIVO' }}
                                </span>
                            </td>
                            <td>{{ date('d/m/Y H:i', strtotime($usr->fecha_creacion)) }}</td>
                            <td>
                                <div style="display: flex; gap: 0.25rem;">
                                    <a href="{{ url('/usuarios/'.$usr->id_usuario) }}" class="btn btn-secondary btn-sm" title="Ver Detalles y Editar Rol">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <form action="{{ url('/usuarios/'.$usr->id_usuario.'/toggle') }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn @if($usr->estado) btn-danger @else btn-success @endif btn-sm" title="@if($usr->estado) Desactivar @else Activar @endif">
                                            @if($usr->estado)
                                                <i class="fas fa-user-slash"></i> Desactivar
                                            @else
                                                <i class="fas fa-user-check"></i> Activar
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--slate-light); padding: 3rem;">
                                No se encontraron usuarios registrados en el sistema.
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
    {{ $usuarios->appends(['search' => $search])->links() }}
</div>
@endsection
