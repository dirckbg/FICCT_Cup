<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema CUP FICCT')</title>
    
    <!-- Google Fonts & FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    @auth
    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="sidebar-title">
                CUP FICCT
                <span class="sidebar-subtitle">Admisión Universitaria</span>
            </a>
            <button class="sidebar-close" id="sidebarClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <ul class="sidebar-menu">
            @php
                $role = \Illuminate\Support\Str::ascii(auth()->user()->rol->nombre_rol ?? '');
            @endphp

            @if($role === 'Administrador')
                <li class="menu-item">
                    <a href="{{ url('/dashboard/admin') }}" class="menu-link {{ Request::is('dashboard/admin') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard Admin
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/usuarios') }}" class="menu-link {{ Request::is('usuarios*') ? 'active' : '' }}">
                        <i class="fas fa-users-cog"></i> Gestión Usuarios
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/postulantes') }}" class="menu-link {{ Request::is('postulantes*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i> Gestión Postulantes
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/notas') }}" class="menu-link {{ Request::is('notas*') ? 'active' : '' }}">
                        <i class="fas fa-marker"></i> Registro de Notas
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/reportes') }}" class="menu-link {{ Request::is('reportes*') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice"></i> Reportes Generales
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('database.schema') }}" class="menu-link {{ Request::is('esquema-base-datos') ? 'active' : '' }}">
                        <i class="fas fa-database"></i> Esquema de Base de Datos
                    </a>
                </li>
            @elseif($role === 'Asistente Academico')
                <li class="menu-item">
                    <a href="{{ url('/dashboard/asistente') }}" class="menu-link {{ Request::is('dashboard/asistente') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard Asistente
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/postulantes') }}" class="menu-link {{ Request::is('postulantes*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i> Gestión Postulantes
                    </a>
                </li>
            @elseif($role === 'Coordinador Academico')
                <li class="menu-item">
                    <a href="{{ url('/dashboard/coordinador') }}" class="menu-link {{ Request::is('dashboard/coordinador') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard Coordinador
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/postulantes') }}" class="menu-link {{ Request::is('postulantes*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i> Consulta Postulantes
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/reportes') }}" class="menu-link {{ Request::is('reportes*') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice"></i> Reportes Académicos
                    </a>
                </li>
            @elseif($role === 'Docente')
                <li class="menu-item">
                    <a href="{{ url('/dashboard/docente') }}" class="menu-link {{ Request::is('dashboard/docente') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Mi Panel Docente
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/notas') }}" class="menu-link {{ Request::is('notas*') ? 'active' : '' }}">
                        <i class="fas fa-marker"></i> Registrar Notas
                    </a>
                </li>
            @elseif($role === 'Postulante')
                <li class="menu-item">
                    <a href="{{ url('/dashboard/postulante') }}" class="menu-link {{ Request::is('dashboard/postulante') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i> Mi Estado Postulante
                    </a>
                </li>
            @elseif($role === 'Autoridad Academica')
                <li class="menu-item">
                    <a href="{{ url('/dashboard/autoridad') }}" class="menu-link {{ Request::is('dashboard/autoridad') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard Autoridad
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ url('/reportes') }}" class="menu-link {{ Request::is('reportes*') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice"></i> Reportes Generales
                    </a>
                </li>
            @endif
        </ul>

        <div class="sidebar-footer">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="main-wrapper">
        <!-- Top Navbar Header -->
        <header class="main-header">
            <button class="hamburger" id="hamburger">
                <i class="fas fa-bars"></i>
            </button>
            <div style="flex: 1;"></div>
            <a class="user-info" href="{{ route('profile.show') }}" style="text-decoration:none;color:inherit;">
                <div class="user-avatar">
                    @if(auth()->user()->foto_perfil)
                        <img src="{{ asset('storage/'.auth()->user()->foto_perfil) }}" alt="{{ auth()->user()->nombre_completo }}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                    @else
                        {{ strtoupper(substr(auth()->user()->nombre_completo ?? 'U', 0, 1)) }}
                    @endif
                </div>
                <div class="user-details">
                    <span class="user-name">{{ auth()->user()->nombre_completo }}</span>
                    <span class="user-role">{{ auth()->user()->rol->nombre_role ?? auth()->user()->rol->nombre_rol }}</span>
                </div>
            </a>
        </header>

        <!-- Main Body -->
        <main class="content-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    @else
        <!-- Guest Content (Auth layouts e.g. login) -->
        <main style="width: 100%; min-height: 100vh;">
            @yield('content')
        </main>
    @endauth

    <!-- Main JS helper -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
