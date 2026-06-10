<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel Principal Responsivo - Sistema CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-tertiary": "#ffffff",
                        "surface-tint": "#0053db",
                        "secondary": "#712ae2",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed": "#2a1700",
                        "on-tertiary-container": "#ffeedd",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#eff4ff",
                        "primary-fixed": "#dbe1ff",
                        "on-error-container": "#93000a",
                        "secondary-container": "#8a4cfc",
                        "background": "#f8f9ff",
                        "on-primary-fixed": "#00174b",
                        "error": "#ba1a1a",
                        "surface-container-highest": "#d3e4fe",
                        "on-tertiary-fixed-variant": "#653e00",
                        "surface-bright": "#f8f9ff",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "on-primary-container": "#eeefff",
                        "on-secondary-fixed": "#25005a",
                        "inverse-surface": "#213145",
                        "primary-container": "#2563eb",
                        "on-surface-variant": "#434655",
                        "on-error": "#ffffff",
                        "on-primary": "#ffffff",
                        "tertiary": "#784b00",
                        "tertiary-container": "#996100",
                        "secondary-fixed-dim": "#d2bbff",
                        "surface-container": "#e5eeff",
                        "surface-dim": "#cbdbf5",
                        "secondary-fixed": "#eaddff",
                        "inverse-on-surface": "#eaf1ff",
                        "surface": "#f8f9ff",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-background": "#0b1c30",
                        "primary": "#004ac6",
                        "on-surface": "#0b1c30",
                        "inverse-primary": "#b4c5ff",
                        "surface-container-high": "#dce9ff",
                        "outline": "#737686",
                        "tertiary-fixed-dim": "#ffb95f",
                        "on-secondary-container": "#fffbff",
                        "on-primary-fixed-variant": "#003ea8",
                        "surface-variant": "#d3e4fe",
                        "on-secondary": "#ffffff",
                        "outline-variant": "#c3c6d7",
                        "tertiary-fixed": "#ffddb8"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xl": "64px",
                        "xs": "8px",
                        "md": "24px",
                        "margin-desktop": "48px",
                        "margin-mobile": "16px",
                        "sm": "16px",
                        "lg": "40px",
                        "gutter": "24px",
                        "base": "4px"
                    },
                    "fontFamily": {
                        "headline-xl": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "body-lg": ["Montserrat"],
                        "body-md": ["Montserrat"],
                        "headline-xl-mobile": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "label-sm": ["Montserrat"],
                        "label-md": ["Montserrat"]
                    },
                    "fontSize": {
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-xl-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
    <style>
        .ambient-glow {
            box-shadow: 0 4px 24px -4px rgba(0, 74, 198, 0.08);
        }
        .ambient-glow:hover {
            box-shadow: 0 8px 32px -4px rgba(0, 74, 198, 0.12);
        }
        #mobile-menu-overlay.hidden { display: none; }
        #sidebar.mobile-hidden { transform: translateX(-100%); }
        @media (min-width: 1024px) {
            #sidebar { transform: translateX(0) !important; }
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex overflow-x-hidden">
@php
    $user = auth()->user();
    $userName = $user->nombre_completo ?? 'Administrador';
    $firstName = explode(' ', trim($userName))[0] ?: 'Administrador';
    $profilePhoto = $user->foto_perfil ? asset('storage/'.$user->foto_perfil) : null;
@endphp

<div class="fixed inset-0 bg-on-background/20 backdrop-blur-sm z-[55] hidden lg:hidden" id="mobile-menu-overlay" onclick="toggleMenu()"></div>

<nav class="fixed left-0 top-0 h-screen w-72 flex flex-col p-md bg-surface-container-low shadow-sm z-[60] transition-transform duration-300 mobile-hidden lg:translate-x-0" id="sidebar">
    <div class="flex items-center justify-between lg:justify-start gap-4 mb-xl px-2">
        <div class="flex items-center gap-4">
            <img alt="Sistema CUP FICCT Logo" class="w-12 h-12 object-contain rounded-lg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhsiZDTDor_AH6MCeDBVwH3d8N9KPWggx7C4VQhPAbFcFDEjVayjX7jImF_zVHORf6_xQsSbWmSNJreSqBf7qZ4pqdHtw_j8MpMCs1AldJOaIUA1NzUrzlQVNvu86QFzVOuV2KfLBeTqi9LuFPVTOTnMKQ_Y-cuDv05UBg97h9LeMmS-h_nfVrt8X5QD4Xo5wWbYt5mYjafni8r0JPSry-3mzvELZ4WviIs7-KQzmmi6c61YfsNdZy84hPD2QKyVe7IzPi0VYomAYZ"/>
            <div>
                <h1 class="font-headline-md text-headline-md font-bold text-primary truncate">CUP FICCT</h1>
                <p class="font-label-sm text-label-sm text-on-surface-variant">Admin Dashboard</p>
            </div>
        </div>
        <button class="lg:hidden p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full" onclick="toggleMenu()">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <div class="flex-1 min-h-0 flex flex-col gap-2 overflow-y-auto overscroll-contain pr-1">
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="{{ route('dashboard.admin') }}">
            <span class="material-symbols-outlined">dashboard</span>
            Panel Principal
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="{{ url('/usuarios') }}">
            <span class="material-symbols-outlined">group</span>
            Gesti&oacute;n de usuarios
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="{{ route('grupos.index') }}">
            <span class="material-symbols-outlined">group_work</span>
            Gesti&oacute;n de grupos
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="{{ url('/postulantes') }}">
            <span class="material-symbols-outlined">person_add</span>
            Gesti&oacute;n de postulantes
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="{{ url('/notas') }}">
            <span class="material-symbols-outlined">quiz</span>
            Ex&aacute;menes y notas
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="{{ url('/reportes') }}">
            <span class="material-symbols-outlined">assessment</span>
            Reportes
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="{{ route('database.schema') }}">
            <span class="material-symbols-outlined">database</span>
            Esquema de base de datos
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="#">
            <span class="material-symbols-outlined">support_agent</span>
            Asistencia
        </a>
    </div>
    <div class="mt-auto flex flex-col gap-2 pt-4 border-t border-outline-variant/30">
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md" href="#">
            <span class="material-symbols-outlined">settings</span>
            Configuraci&oacute;n
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md">
                <span class="material-symbols-outlined">logout</span>
                Cerrar sesi&oacute;n
            </button>
        </form>
    </div>
</nav>

<div class="flex-1 flex flex-col min-h-screen lg:ml-72 w-full overflow-x-hidden">
    <header class="flex justify-between items-center h-20 px-4 md:px-xl w-full bg-surface-bright z-40 sticky top-0 shadow-sm md:shadow-none">
        <div class="flex items-center gap-4">
            <button class="lg:hidden p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full" onclick="toggleMenu()">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <form class="relative w-full max-w-xs md:max-w-96 hidden sm:block" action="{{ url('/postulantes') }}" method="GET">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input class="w-full pl-12 pr-4 py-2.5 bg-surface-container-low border border-outline-variant/50 rounded-full focus:outline-none focus:border-primary font-body-md text-body-md text-on-surface" name="search" placeholder="Buscar..." type="text"/>
            </form>
        </div>
        <a class="flex items-center gap-4 text-left" href="{{ route('profile.show') }}" aria-label="Abrir perfil">
            <div class="hidden md:flex flex-col items-end">
                <span class="font-label-md text-label-md text-on-surface">{{ $userName }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">CUP Portal</span>
            </div>
            <div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant/30">
                <img alt="Admin Profile" class="w-full h-full object-cover" src="{{ $profilePhoto ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBmb_ftuSkArPIrsvglfsxHZSjO3f7NnYVeurc60c29R4seGFOI7_--vEJv688WXOKd7N94h2PurrtabIWdN6KUufJDEAnPuw9N8wb447OnROYUOyI5GfYPfVFJ0OW0Serp03721FhX7wZEgpm3q54G-ZV1OtIbxLGTM-vMeuvVycARbjHu__QezadKLZNoRrrjU8BtDzH_UKgNh5mpoRn5GpRd1OZm2ivFc2_IIU98mzBWR46nnzCdOFUYinOsN4TkOeSkxSPyVBj5' }}"/>
            </div>
        </a>
    </header>

    <main class="flex-1 p-4 md:p-xl overflow-y-auto w-full">
        <div class="mb-8 md:mb-xl flex flex-col md:flex-row justify-between items-start md:items-end gap-2">
            <div>
                <h2 class="font-headline-xl text-headline-xl-mobile md:text-headline-xl text-on-surface mb-2">Bienvenido al Sistema CUP</h2>
                <p class="font-body-lg text-body-md md:text-body-lg text-on-surface-variant">Hola, {{ $firstName }}. Aqu&iacute; tienes un resumen de la actividad reciente.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-gutter mb-8 md:mb-xl">
            <div class="bg-surface-container-lowest rounded-xl p-4 md:p-6 ambient-glow flex flex-col justify-between h-28 md:h-32 transition-transform hover:scale-[1.02]">
                <div class="flex justify-between items-start">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Postulantes</span>
                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">groups</span>
                </div>
                <span class="font-headline-lg text-headline-md md:text-headline-lg text-on-surface">{{ number_format($stats['total_postulantes']) }}</span>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-4 md:p-6 ambient-glow flex flex-col justify-between h-28 md:h-32 transition-transform hover:scale-[1.02]">
                <div class="flex justify-between items-start">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Aprobados</span>
                    <span class="material-symbols-outlined text-green-600" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                </div>
                <span class="font-headline-lg text-headline-md md:text-headline-lg text-on-surface">{{ number_format($stats['aprobados']) }}</span>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-4 md:p-6 ambient-glow flex flex-col justify-between h-28 md:h-32 transition-transform hover:scale-[1.02]">
                <div class="flex justify-between items-start">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Reprobados</span>
                    <span class="material-symbols-outlined text-error" style="font-variation-settings: 'FILL' 1;">cancel</span>
                </div>
                <span class="font-headline-lg text-headline-md md:text-headline-lg text-on-surface">{{ number_format($stats['reprobados']) }}</span>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-4 md:p-6 ambient-glow flex flex-col justify-between h-28 md:h-32 transition-transform hover:scale-[1.02]">
                <div class="flex justify-between items-start">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Grupos</span>
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">view_module</span>
                </div>
                <span class="font-headline-lg text-headline-md md:text-headline-lg text-on-surface">{{ number_format($stats['total_grupos']) }}</span>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-4 md:p-6 ambient-glow flex flex-col justify-between h-28 md:h-32 transition-transform hover:scale-[1.02]">
                <div class="flex justify-between items-start">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Docentes</span>
                    <span class="material-symbols-outlined text-tertiary-container" style="font-variation-settings: 'FILL' 1;">school</span>
                </div>
                <span class="font-headline-lg text-headline-md md:text-headline-lg text-on-surface">{{ number_format($stats['total_docentes']) }}</span>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-4 md:p-6 ambient-glow flex flex-col justify-between h-28 md:h-32 transition-transform hover:scale-[1.02]">
                <div class="flex justify-between items-start">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Activos</span>
                    <span class="material-symbols-outlined text-primary-container" style="font-variation-settings: 'FILL' 1;">admin_panel_settings</span>
                </div>
                <span class="font-headline-lg text-headline-md md:text-headline-lg text-on-surface">{{ number_format($stats['total_usuarios']) }}</span>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 md:gap-gutter">
            <div class="col-span-12 flex flex-col gap-8 md:gap-xl lg:col-span-12">
                <section class="bg-surface-container-lowest rounded-xl p-6 md:p-8 ambient-glow">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-6">Accesos R&aacute;pidos</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($quickActions as $action)
                            <a href="{{ $action['url'] }}" class="flex flex-col items-center justify-center p-4 md:p-6 bg-surface-container-low rounded-xl hover:bg-surface-container-high hover:scale-[1.02] transition-all text-on-surface-variant group">
                                <span class="material-symbols-outlined text-3xl md:text-4xl mb-2 md:mb-3 group-hover:text-primary transition-colors">
                                    @switch($action['label'])
                                        @case('Registrar postulante') person_add @break
                                        @case('Buscar postulante') search @break
                                        @case('Gestionar usuarios') manage_accounts @break
                                        @case('Registrar notas') grading @break
                                        @case('Ver reportes') analytics @break
                                        @default dataset
                                    @endswitch
                                </span>
                                <span class="font-label-md text-label-md text-center">{{ $action['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="bg-surface-container-lowest rounded-xl p-6 md:p-8 ambient-glow overflow-x-auto">
                    <div class="flex justify-between items-center mb-6 min-w-[400px]">
                        <h3 class="font-headline-md text-headline-md text-on-surface">Actividad Reciente</h3>
                        <a href="{{ url('/postulantes') }}" class="text-primary font-label-md text-label-md hover:underline">Ver todo</a>
                    </div>
                    <div class="min-w-[600px] md:min-w-0">
                        <table class="w-full text-left border-collapse">
                            <thead>
                            <tr class="border-b border-outline-variant/30">
                                <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase">Acci&oacute;n</th>
                                <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase">Usuario</th>
                                <th class="py-3 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase">Fecha</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($recentPostulantes as $postulante)
                                <tr class="border-b border-outline-variant/10 hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center">
                                                <span class="material-symbols-outlined text-sm">person_add</span>
                                            </div>
                                            <span class="font-body-md text-body-md text-on-surface">Nuevo postulante registrado</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-body-md text-body-md text-on-surface-variant">{{ trim($postulante->nombres.' '.$postulante->apellidos) }}</td>
                                    <td class="py-4 px-4 font-body-md text-body-md text-on-surface-variant">
                                        {{ $postulante->fecha_registro ? \Illuminate\Support\Carbon::parse($postulante->fecha_registro)->format('d/m/Y H:i') : $postulante->estado_postulante }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="border-b border-outline-variant/10 hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center">
                                                <span class="material-symbols-outlined text-sm">info</span>
                                            </div>
                                            <span class="font-body-md text-body-md text-on-surface">Sin actividad reciente</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-body-md text-body-md text-on-surface-variant">Sistema CUP</td>
                                    <td class="py-4 px-4 font-body-md text-body-md text-on-surface-variant">Pendiente</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <div class="col-span-12 lg:col-span-4 flex flex-col gap-8 md:gap-xl">
                <section class="bg-surface-container-lowest rounded-xl p-6 ambient-glow border border-outline-variant/20">
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-secondary-fixed rounded-lg text-on-secondary-fixed flex-shrink-0">
                            <span class="material-symbols-outlined">lightbulb</span>
                        </div>
                        <div>
                            <h4 class="font-label-md text-label-md text-on-surface mb-1">Consejo del sistema</h4>
                            <p class="font-body-sm text-sm text-on-surface-variant leading-relaxed">Recuerde validar los documentos de los postulantes antes de generar los reportes finales para evitar inconsistencias en el sistema acad&eacute;mico.</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>

<script>
    function toggleMenu() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-menu-overlay');

        sidebar.classList.toggle('mobile-hidden');
        overlay.classList.toggle('hidden');

        if (!sidebar.classList.contains('mobile-hidden')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }

</script>
</body>
</html>
