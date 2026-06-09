<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Postulante - Sistema CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary": "#712ae2",
                        "surface-tint": "#0053db",
                        "on-secondary": "#ffffff",
                        "background": "#f8f9ff",
                        "secondary-fixed": "#eaddff",
                        "on-primary": "#ffffff",
                        "on-surface-variant": "#434655",
                        "primary-container": "#2563eb",
                        "error": "#ba1a1a",
                        "outline-variant": "#c3c6d7",
                        "on-surface": "#0b1c30",
                        "on-primary-fixed": "#00174b",
                        "tertiary-fixed-dim": "#ffb95f",
                        "primary-fixed": "#dbe1ff",
                        "on-error": "#ffffff",
                        "primary": "#004ac6",
                        "on-tertiary-container": "#ffeedd",
                        "inverse-surface": "#213145",
                        "inverse-on-surface": "#eaf1ff",
                        "on-tertiary-fixed": "#2a1700",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#cbdbf5",
                        "surface-container-high": "#dce9ff",
                        "on-error-container": "#93000a",
                        "surface-container-highest": "#d3e4fe",
                        "error-container": "#ffdad6",
                        "secondary-fixed-dim": "#d2bbff",
                        "surface-variant": "#d3e4fe",
                        "on-tertiary-fixed-variant": "#653e00",
                        "on-primary-fixed-variant": "#003ea8",
                        "on-primary-container": "#eeefff",
                        "inverse-primary": "#b4c5ff",
                        "tertiary-container": "#996100",
                        "outline": "#737686",
                        "on-secondary-fixed": "#25005a",
                        "surface-container-low": "#eff4ff",
                        "on-secondary-container": "#fffbff",
                        "on-background": "#0b1c30",
                        "secondary-container": "#8a4cfc",
                        "surface-container": "#e5eeff",
                        "surface-bright": "#f8f9ff",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "tertiary-fixed": "#ffddb8",
                        "tertiary": "#784b00",
                        "surface-container-lowest": "#ffffff",
                        "surface": "#f8f9ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xl": "64px",
                        "md": "24px",
                        "margin-desktop": "48px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "lg": "40px",
                        "xs": "8px",
                        "sm": "16px",
                        "base": "4px"
                    },
                    "fontFamily": {
                        "headline-xl-mobile": ["Montserrat"],
                        "body-lg": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "label-md": ["Montserrat"],
                        "headline-xl": ["Montserrat"],
                        "body-md": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "label-sm": ["Montserrat"]
                    },
                    "fontSize": {
                        "headline-xl-mobile": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "headline-xl": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "fontWeight": "600" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }]
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .ambient-glow {
            box-shadow: 0 10px 30px -5px rgba(0, 83, 219, 0.04), 0 4px 10px -5px rgba(0, 83, 219, 0.02);
        }
        .ambient-glow:hover {
            box-shadow: 0 15px 35px -5px rgba(0, 83, 219, 0.08), 0 8px 15px -5px rgba(0, 83, 219, 0.04);
            transform: translateY(-2px);
        }
        #mobile-menu-overlay {
            transition: opacity 0.3s ease;
        }
        #sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-hidden {
            transform: translateX(-100%);
        }
        @media (min-width: 768px) {
            .sidebar-hidden {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="text-on-surface flex min-h-screen bg-surface-container-lowest">
@php
    $nombreCompleto = $postulante ? trim($postulante->nombres.' '.$postulante->apellidos) : (auth()->user()->nombre_completo ?? 'Postulante');
    $iniciales = collect(explode(' ', $nombreCompleto))->filter()->take(2)->map(fn ($name) => strtoupper(substr($name, 0, 1)))->implode('') ?: 'JP';
    $estadoActual = $postulante->estado_postulante ?? 'EN PROCESO';
    $estadoTexto = in_array($estadoActual, ['APROBADO', 'REPROBADO']) ? $estadoActual : 'En Proceso';
    $carreraPrimera = $postulante?->carrera1?->nombre_carrera ?? 'Ingenieria en Sistemas';
    $carreraSegunda = $postulante?->carrera2?->nombre_carrera ?? 'Ingenieria Informatica';
    $grupoAsignado = $grupo?->codigo_grupo ?? 'Pendiente';
    $profilePhoto = auth()->user()->foto_perfil ? asset('storage/'.auth()->user()->foto_perfil) : null;
@endphp

<div class="fixed inset-0 bg-on-surface/40 z-40 hidden md:hidden" id="mobile-menu-overlay" onclick="toggleSidebar()"></div>

<aside class="fixed left-0 top-0 h-full z-50 flex flex-col p-md w-72 bg-surface-container-low shadow-sm sidebar-hidden md:translate-x-0" id="sidebar">
    <div class="flex items-center justify-between mb-lg px-sm">
        <div class="flex items-center gap-xs">
            <img alt="Logo Institucional" class="w-12 h-12 object-contain rounded-full bg-white p-1" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCT6X2874IS10fBxmmgsjqoGRKxqe-5IPCe1bT-vnEzx9GXJsELbr027E_zvdv4BQdI2UhRm7c20H94sgG0jtB2lipA89jdWxmCrb1h8DKCB5qW91BTRiOzi9SjYUghbWsHaCN2uQ28KH4QbjAy2wQLm0Zq0B8rHNhpu0xnN9L7F1KGKQCZqcHee3LLGuQv2cWriiEDBfHxkMVrW33tmQgyI2jbr2jLx87fpMGoi18kKoWnRewUf2Xr2v_H5zJkTsYMQ8-2fI-EILIz"/>
            <div>
                <h1 class="font-headline-md text-headline-md font-bold text-primary">CUP FICCT</h1>
                <p class="font-label-sm text-label-sm text-on-surface-variant">Portal del Postulante</p>
            </div>
        </div>
        <button class="md:hidden p-2 rounded-full hover:bg-surface-container-high" onclick="toggleSidebar()">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex-1 min-h-0 flex flex-col gap-base mt-md overflow-y-auto overscroll-contain pr-xs">
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-primary font-bold bg-primary-container/10 border-r-4 border-primary" href="{{ route('dashboard.postulante') }}">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
            <span class="font-label-md text-label-md">Panel Principal</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-on-surface-variant hover:text-primary hover:bg-surface-container-high" href="#mis-datos">
            <span class="material-symbols-outlined">person</span>
            <span class="font-label-md text-label-md">Mis datos</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-on-surface-variant hover:text-primary hover:bg-surface-container-high" href="#inscripcion">
            <span class="material-symbols-outlined">edit_note</span>
            <span class="font-label-md text-label-md">Mi inscripci&oacute;n</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-on-surface-variant hover:text-primary hover:bg-surface-container-high" href="#requisitos">
            <span class="material-symbols-outlined">assignment_late</span>
            <span class="font-label-md text-label-md">Requisitos</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-on-surface-variant hover:text-primary hover:bg-surface-container-high" href="#carrera">
            <span class="material-symbols-outlined">school</span>
            <span class="font-label-md text-label-md">Carrera postulada</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-on-surface-variant hover:text-primary hover:bg-surface-container-high" href="#notas">
            <span class="material-symbols-outlined">grade</span>
            <span class="font-label-md text-label-md">Mis notas</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-on-surface-variant hover:text-primary hover:bg-surface-container-high" href="#estado-final">
            <span class="material-symbols-outlined">verified_user</span>
            <span class="font-label-md text-label-md">Mi estado final</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-full transition-all duration-200 text-on-surface-variant hover:text-primary hover:bg-surface-container-high" href="#comunicados">
            <span class="material-symbols-outlined">campaign</span>
            <span class="font-label-md text-label-md">Comunicados</span>
        </a>
    </nav>
    <div class="mt-auto pt-md">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-sm w-full px-md py-sm rounded-full bg-error-container text-on-error-container hover:bg-error hover:text-on-error transition-colors font-label-md text-label-md">
                <span class="material-symbols-outlined">logout</span>
                Cerrar Sesi&oacute;n
            </button>
        </form>
    </div>
</aside>

<div class="flex-1 flex flex-col md:ml-72 min-h-screen">
    <header class="sticky top-0 z-30 flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-sm bg-surface-container-lowest/80 backdrop-blur-md border-b border-surface-variant/50">
        <div class="flex items-center gap-sm">
            <button class="md:hidden p-2 rounded-full hover:bg-surface-container-high text-on-surface-variant" onclick="toggleSidebar()">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div>
                <h2 class="font-headline-md md:font-headline-lg text-headline-md md:text-headline-lg font-bold text-on-surface">Panel del Postulante</h2>
                <p class="hidden sm:block font-body-md text-body-md text-on-surface-variant">Admisi&oacute;n Universitaria CUP</p>
            </div>
        </div>
        <div class="flex items-center gap-xs sm:gap-md">
            <button class="p-2 rounded-full hover:bg-surface-container-high transition-colors text-on-surface-variant relative">
                <span class="material-symbols-outlined">notifications</span>
                <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
            </button>
            <div class="hidden sm:block h-8 w-px bg-outline-variant mx-1"></div>
            <a class="flex items-center gap-sm bg-surface-container-low px-2 md:px-4 py-1.5 md:py-2 rounded-full" href="{{ route('profile.show') }}">
                <div class="w-8 md:w-10 h-8 md:h-10 rounded-full bg-primary-container text-primary flex items-center justify-center font-bold text-base md:text-lg overflow-hidden">
                    @if($profilePhoto)
                        <img class="w-full h-full object-cover" src="{{ $profilePhoto }}" alt="{{ $nombreCompleto }}">
                    @else
                        {{ $iniciales }}
                    @endif
                </div>
                <div class="hidden lg:flex flex-col">
                    <span class="font-label-md text-label-md text-on-surface font-bold">{{ $nombreCompleto }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant text-[10px]">CI: {{ $postulante->ci ?? auth()->user()->usuario ?? 'N/A' }}</span>
                </div>
            </a>
        </div>
    </header>

    <main class="flex-1 p-margin-mobile md:p-margin-desktop overflow-y-auto bg-surface-container-lowest">
        <div class="mb-lg flex flex-col md:flex-row md:items-center justify-between bg-primary text-on-primary p-md md:p-lg rounded-lg ambient-glow">
            <div class="flex items-center gap-sm mb-4 md:mb-0">
                <span class="material-symbols-outlined text-3xl">info</span>
                <div>
                    <h3 class="font-headline-md text-headline-md">Estado Actual: <span class="font-bold opacity-100">{{ $estadoTexto }}</span></h3>
                    <p class="font-body-md text-body-md mt-1 opacity-90">Completa todos los requisitos para finalizar tu inscripci&oacute;n.</p>
                </div>
            </div>
            <div class="flex items-center justify-between md:block text-right">
                <span class="font-label-sm text-label-sm uppercase tracking-wider opacity-80 block mb-1">Progreso General</span>
                <div class="text-3xl md:text-4xl font-bold">{{ $progresoGeneral }}%</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-xl">
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-gutter">
                <div id="carrera" class="bg-surface-container-low rounded-lg p-md ambient-glow transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-primary bg-primary-container/20 p-2 rounded-full">school</span>
                        <span class="px-3 py-1 bg-white/50 text-on-surface-variant text-xs font-bold rounded-full">1ra Opci&oacute;n</span>
                    </div>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Carrera Postulada</p>
                    <h4 class="font-headline-md text-headline-md text-on-surface">{{ $carreraPrimera }}</h4>
                </div>
                <div class="bg-surface-container-low rounded-lg p-md ambient-glow transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-secondary bg-secondary-container/20 p-2 rounded-full">alt_route</span>
                        <span class="px-3 py-1 bg-white/50 text-on-surface-variant text-xs font-bold rounded-full">2da Opci&oacute;n</span>
                    </div>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Segunda Opci&oacute;n</p>
                    <h4 class="font-headline-md text-headline-md text-on-surface">{{ $carreraSegunda }}</h4>
                </div>
                <div id="requisitos" class="bg-surface-container-low rounded-lg p-md ambient-glow transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-tertiary bg-tertiary-container/20 p-2 rounded-full">task_alt</span>
                        <span class="px-3 py-1 bg-white/50 text-on-surface-variant text-xs font-bold rounded-full">Progreso</span>
                    </div>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Requisitos Presentados</p>
                    <div class="flex items-end gap-2">
                        <h4 class="font-headline-md text-headline-md text-on-surface">{{ $progresoRequisitos }}%</h4>
                        <div class="flex-1 h-2 bg-surface-variant rounded-full mb-2 ml-2">
                            <div class="h-full bg-tertiary rounded-full" style="width: {{ $progresoRequisitos }}%"></div>
                        </div>
                    </div>
                </div>
                <div id="inscripcion" class="bg-surface-container-low rounded-lg p-md ambient-glow transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-error bg-error-container/20 p-2 rounded-full">groups</span>
                        <span class="px-3 py-1 bg-white/50 text-on-surface-variant text-xs font-bold rounded-full">Asignaci&oacute;n</span>
                    </div>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mb-1">Grupo Asignado</p>
                    <h4 class="font-headline-md text-headline-md text-on-surface">{{ $grupoAsignado }}</h4>
                </div>
            </div>

            <div id="notas" class="lg:col-span-4 bg-surface-container-low rounded-lg p-md ambient-glow flex flex-col">
                <h3 class="font-headline-md text-headline-md mb-md flex items-center gap-2 border-b border-surface-variant pb-2">
                    <span class="material-symbols-outlined text-primary">assessment</span> Resumen Acad&eacute;mico
                </h3>
                <div class="flex-1 overflow-y-auto min-h-[200px]">
                    <table class="w-full text-left border-collapse">
                        <tbody>
                        @forelse($notas as $nota)
                            <tr class="border-b border-surface-variant/50 hover:bg-surface-container-high transition-colors">
                                <td class="py-3 font-body-md text-body-md">{{ $nota->materia->nombre_materia ?? 'Materia' }}</td>
                                <td class="py-3 font-label-md text-label-md text-right text-primary font-bold">{{ $nota->promedio > 0 ? number_format($nota->promedio, 2) : 'Pendiente' }}</td>
                            </tr>
                        @empty
                            <tr class="border-b border-surface-variant/50 hover:bg-surface-container-high transition-colors">
                                <td class="py-3 font-body-md text-body-md">Computaci&oacute;n</td>
                                <td class="py-3 font-label-md text-label-md text-right text-primary font-bold">Pendiente</td>
                            </tr>
                            <tr class="border-b border-surface-variant/50 hover:bg-surface-container-high transition-colors">
                                <td class="py-3 font-body-md text-body-md">Matem&aacute;ticas</td>
                                <td class="py-3 font-label-md text-label-md text-right text-primary font-bold">Pendiente</td>
                            </tr>
                            <tr class="border-b border-surface-variant/50 hover:bg-surface-container-high transition-colors">
                                <td class="py-3 font-body-md text-body-md">Ingl&eacute;s</td>
                                <td class="py-3 font-label-md text-label-md text-right text-primary font-bold">Pendiente</td>
                            </tr>
                            <tr class="border-b border-surface-variant/50 hover:bg-surface-container-high transition-colors">
                                <td class="py-3 font-body-md text-body-md">F&iacute;sica</td>
                                <td class="py-3 font-label-md text-label-md text-right text-primary font-bold">Pendiente</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div id="estado-final" class="mt-md pt-4 border-t border-surface-variant flex justify-between items-center bg-white/40 p-4 rounded-xl">
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase">Promedio Final</span>
                    <span class="font-headline-md text-headline-md text-primary font-bold">{{ $promedioFinal ? number_format($promedioFinal, 2) : '--' }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter mb-xl">
            <div class="bg-surface-container-low rounded-lg p-md ambient-glow">
                <h3 class="font-headline-md text-headline-md mb-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">timeline</span> Progreso de Admisi&oacute;n
                </h3>
                <div class="relative pl-6 border-l-2 border-surface-variant ml-4 space-y-6">
                    <div class="relative">
                        <div class="absolute -left-[35px] bg-primary text-on-primary w-8 h-8 rounded-full flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <h4 class="font-label-md text-label-md text-on-surface font-bold">Registro de datos</h4>
                        <p class="font-label-sm text-label-sm text-primary mt-1">Completado</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-[35px] bg-primary text-on-primary w-8 h-8 rounded-full flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <h4 class="font-label-md text-label-md text-on-surface font-bold">Verificaci&oacute;n de requisitos</h4>
                        <p class="font-label-sm text-label-sm text-primary mt-1">{{ $progresoRequisitos >= 100 ? 'Completado' : 'En proceso' }}</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-[35px] bg-tertiary text-on-tertiary w-8 h-8 rounded-full flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-sm">hourglass_empty</span>
                        </div>
                        <h4 class="font-label-md text-label-md text-on-surface font-bold">Inscripci&oacute;n confirmada</h4>
                        <p class="font-label-sm text-label-sm text-tertiary mt-1">{{ $inscripcion ? $inscripcion->estado_inscripcion : 'En proceso' }}</p>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-[35px] bg-surface-variant text-on-surface-variant w-8 h-8 rounded-full flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-sm">pending</span>
                        </div>
                        <h4 class="font-label-md text-label-md text-on-surface-variant">Asignaci&oacute;n de grupo</h4>
                        <p class="font-label-sm text-label-sm text-outline mt-1">{{ $grupo ? 'Asignado' : 'Pendiente' }}</p>
                    </div>
                </div>
            </div>

            <div id="comunicados" class="bg-surface-container-low rounded-lg p-md ambient-glow flex flex-col">
                <h3 class="font-headline-md text-headline-md mb-md flex items-center gap-2 border-b border-surface-variant pb-2">
                    <span class="material-symbols-outlined text-secondary">campaign</span> &Uacute;ltimos Comunicados
                </h3>
                <div class="space-y-4 flex-1">
                    <div class="bg-white/60 p-4 rounded-lg border-l-4 border-secondary hover:bg-surface-container-high transition-colors cursor-pointer">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-label-sm text-label-sm text-secondary font-bold">Importante</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant text-xs">Hoy</span>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface">Recuerda revisar tus requisitos pendientes en la secci&oacute;n de 'Requisitos'. Tienes hasta el viernes para regularizar.</p>
                    </div>
                    <div class="bg-white/60 p-4 rounded-lg border-l-4 border-primary hover:bg-surface-container-high transition-colors cursor-pointer">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-label-sm text-label-sm text-primary font-bold">Aviso General</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant text-xs">Hace 2 d&iacute;as</span>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface">La asignaci&oacute;n de grupos ser&aacute; publicada pr&oacute;ximamente. Mantente atento a esta secci&oacute;n.</p>
                    </div>
                </div>
                <a class="mt-4 pt-4 text-center font-label-md text-label-md text-primary hover:underline" href="#comunicados">Ver todos los comunicados</a>
            </div>
        </div>

        <div class="mb-xl" id="mis-datos">
            <h3 class="font-headline-md text-headline-md mb-md text-on-surface">Accesos R&aacute;pidos</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-sm md:gap-gutter">
                <a class="bg-surface-container-low p-4 rounded-lg text-center ambient-glow flex flex-col items-center justify-center gap-2 group hover:bg-primary hover:text-on-primary transition-all" href="#mis-datos">
                    <span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl">person_search</span>
                    <span class="font-label-md text-label-md">Ver mis datos</span>
                </a>
                <a class="bg-surface-container-low p-4 rounded-lg text-center ambient-glow flex flex-col items-center justify-center gap-2 group hover:bg-primary hover:text-on-primary transition-all" href="#mis-datos">
                    <span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl">edit_square</span>
                    <span class="font-label-md text-label-md">Editar info</span>
                </a>
                <a class="bg-surface-container-low p-4 rounded-lg text-center ambient-glow flex flex-col items-center justify-center gap-2 group hover:bg-primary hover:text-on-primary transition-all" href="#requisitos">
                    <span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl">fact_check</span>
                    <span class="font-label-md text-label-md">Consultar requisitos</span>
                </a>
                <a class="bg-surface-container-low p-4 rounded-lg text-center ambient-glow flex flex-col items-center justify-center gap-2 group hover:bg-primary hover:text-on-primary transition-all" href="#inscripcion">
                    <span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl">groups</span>
                    <span class="font-label-md text-label-md">Ver grupo</span>
                </a>
                <a class="bg-surface-container-low p-4 rounded-lg text-center ambient-glow flex flex-col items-center justify-center gap-2 group hover:bg-primary hover:text-on-primary transition-all" href="#notas">
                    <span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl">grade</span>
                    <span class="font-label-md text-label-md">Consultar notas</span>
                </a>
                <a class="bg-surface-container-low p-4 rounded-lg text-center ambient-glow flex flex-col items-center justify-center gap-2 group hover:bg-primary hover:text-on-primary transition-all" href="#estado-final">
                    <span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl">workspace_premium</span>
                    <span class="font-label-md text-label-md">Resultado final</span>
                </a>
            </div>
        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-menu-overlay');

        if (sidebar.classList.contains('sidebar-hidden')) {
            sidebar.classList.remove('sidebar-hidden');
            overlay.classList.remove('hidden');
        } else {
            sidebar.classList.add('sidebar-hidden');
            overlay.classList.add('hidden');
        }
    }
</script>
</body>
</html>
