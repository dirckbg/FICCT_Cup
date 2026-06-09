<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion de Postulantes - Sistema CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#004ac6",
                        "primary-container": "#2563eb",
                        secondary: "#712ae2",
                        tertiary: "#784b00",
                        error: "#ba1a1a",
                        background: "#f8f9ff",
                        surface: "#f8f9ff",
                        "surface-container": "#e5eeff",
                        "surface-container-low": "#eff4ff",
                        "surface-container-high": "#dce9ff",
                        "surface-variant": "#d3e4fe",
                        "on-background": "#0b1c30",
                        "on-surface": "#0b1c30",
                        "on-surface-variant": "#434655",
                        outline: "#737686",
                        "outline-variant": "#c3c6d7"
                    },
                    spacing: {
                        xs: "8px", sm: "16px", md: "24px", lg: "40px", xl: "64px",
                        gutter: "24px"
                    },
                    fontFamily: { sans: ["Montserrat"] }
                }
            }
        };
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .ambient-glow { box-shadow: 0 20px 30px -10px rgba(0, 74, 198, 0.04); }
        .oval-card { border-radius: 2rem; }
        .pill-shape { border-radius: 9999px; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #d3e4fe; border-radius: 10px; }
        #mobile-overlay.hidden { display: none; }
        @media (max-width: 1023px) {
            #sidebar { transform: translateX(-100%); transition: transform .3s ease; }
            #sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen">
@php
    $user = auth()->user();
    $role = $user->rol->nombre_rol ?? '';
    $canManage = in_array(\Illuminate\Support\Str::ascii($role), ['Administrador', 'Asistente Academico']);
    $profilePhoto = $user->foto_perfil ? asset('storage/'.$user->foto_perfil) : null;
    $tabs = [
        'todos' => 'Todos',
        'pendientes' => 'Pendientes',
        'aprobados' => 'Aprobados',
        'rechazados' => 'Rechazados',
    ];
@endphp

<div class="fixed inset-0 z-40 bg-on-background/30 backdrop-blur-sm hidden lg:hidden" id="mobile-overlay" onclick="toggleSidebar()"></div>

<aside class="h-screen w-64 fixed left-0 top-0 bg-surface-container flex flex-col py-md px-sm shadow-sm z-50" id="sidebar">
    <div class="mb-xl px-sm flex justify-between items-start">
        <div>
            <h1 class="font-bold text-primary text-xl">Sistema CUP FICCT</h1>
            <p class="text-on-surface-variant opacity-70">Gestion Academica</p>
        </div>
        <button class="lg:hidden p-1" type="button" onclick="toggleSidebar()">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex-grow space-y-xs overflow-y-auto custom-scrollbar">
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('dashboard.admin') }}">
            <span class="material-symbols-outlined">dashboard</span><span>Panel principal</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-primary font-bold border-r-4 border-primary bg-primary-container/10" href="{{ route('postulantes.index') }}">
            <span class="material-symbols-outlined">person_search</span><span>Consulta de postulantes</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('grupos.index') }}">
            <span class="material-symbols-outlined">group</span><span>Gestion de grupos</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('usuarios.index') }}">
            <span class="material-symbols-outlined">record_voice_over</span><span>Asignacion de docentes</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('notas.index') }}">
            <span class="material-symbols-outlined">menu_book</span><span>Materias</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="#">
            <span class="material-symbols-outlined">meeting_room</span><span>Aulas y horarios</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('notas.index') }}">
            <span class="material-symbols-outlined">assignment_turned_in</span><span>Evaluaciones</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="#">
            <span class="material-symbols-outlined">how_to_reg</span><span>Asistencia</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="{{ route('reportes.index') }}">
            <span class="material-symbols-outlined">bar_chart</span><span>Reportes academicos</span>
        </a>
        <a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-variant/50" href="#">
            <span class="material-symbols-outlined">settings</span><span>Configuracion academica</span>
        </a>
    </nav>
</aside>

<header class="fixed top-0 left-0 right-0 h-16 bg-surface flex justify-between items-center px-4 lg:px-lg py-sm lg:ml-64 shadow-sm z-40">
    <div class="flex items-center flex-1 max-w-md gap-2">
        <button class="lg:hidden p-2" type="button" onclick="toggleSidebar()">
            <span class="material-symbols-outlined">menu</span>
        </button>
        <form class="relative w-full" action="{{ route('postulantes.index') }}" method="GET">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="hidden" name="sort" value="{{ $sort }}">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
            <input class="w-full pl-12 pr-4 py-2 bg-surface-container-low border-none pill-shape focus:ring-2 focus:ring-primary/20" name="search" placeholder="Buscar postulantes..." type="text" value="{{ $search }}">
        </form>
    </div>
    <div class="flex items-center gap-md">
        <div class="hidden sm:flex items-center gap-sm">
            <span class="px-sm py-1 bg-primary/10 text-primary pill-shape font-semibold text-sm">1-{{ now()->year }}</span>
            <span class="material-symbols-outlined text-on-surface-variant">help</span>
        </div>
        <div class="hidden md:block h-8 w-px bg-outline-variant/30"></div>
        <div class="flex items-center gap-sm">
            <div class="hidden md:block text-right">
                <p class="font-semibold text-sm leading-tight">{{ $user->nombre_completo }} - CUP Portal</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="text-[10px] text-on-surface-variant hover:text-error uppercase tracking-wider font-bold" type="submit">Cerrar Sesion</button>
                </form>
            </div>
            <a class="h-10 w-10 rounded-full bg-primary-container/20 overflow-hidden border-2 border-primary/10 flex items-center justify-center font-bold text-primary" href="{{ route('profile.show') }}">
                @if($profilePhoto)
                    <img alt="{{ $user->nombre_completo }}" class="h-full w-full object-cover" src="{{ $profilePhoto }}">
                @else
                    {{ strtoupper(substr($user->nombre_completo ?? 'A', 0, 1)) }}
                @endif
            </a>
        </div>
    </div>
</header>

<main class="lg:ml-64 pt-20 p-4 lg:p-lg">
    <div class="max-w-7xl mx-auto space-y-lg">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-green-100 text-green-800 font-semibold">{{ session('success') }}</div>
        @endif

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-md">
            <div>
                <h2 class="font-bold text-3xl text-on-background">Gestion de Postulantes</h2>
                <p class="text-on-surface-variant">Supervision y validacion del proceso de inscripcion para el nuevo ciclo academico.</p>
            </div>
            <div class="flex flex-wrap gap-sm">
                <a class="flex items-center gap-xs px-md py-2 bg-white border border-outline-variant text-on-surface pill-shape font-semibold text-sm hover:bg-surface-container-low shadow-sm" href="{{ route('postulantes.export') }}">
                    <span class="material-symbols-outlined text-[20px]">file_download</span>Exportar Reporte
                </a>
                @if($canManage)
                    <a class="flex items-center gap-xs px-lg py-2 bg-primary text-white pill-shape font-semibold text-sm hover:scale-105 shadow-lg shadow-primary/20" href="{{ route('postulantes.create') }}">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>Nuevo Postulante
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
            @foreach([
                ['groups', 'primary', 'Total Postulantes', $stats['total']],
                ['pending_actions', 'secondary', 'Pendientes Validacion', $stats['pendientes']],
                ['how_to_reg', 'tertiary', 'Inscriptos', $stats['inscritos']],
                ['payments', 'green-600', 'Pagos Confirmados', $stats['pagados']],
            ] as [$icon, $color, $label, $value])
                <div class="bg-white oval-card p-md ambient-glow flex items-center gap-md">
                    <div class="h-14 w-14 rounded-full bg-{{ $color }}/10 flex items-center justify-center text-{{ $color }}">
                        <span class="material-symbols-outlined text-[32px]">{{ $icon }}</span>
                    </div>
                    <div>
                        <p class="text-xs text-on-surface-variant uppercase tracking-widest font-medium">{{ $label }}</p>
                        <h3 class="text-2xl font-semibold text-on-surface">{{ number_format($value) }}</h3>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-white oval-card ambient-glow overflow-hidden">
            <div class="px-md py-sm border-b border-surface-container flex flex-wrap items-center justify-between gap-md">
                <div class="flex flex-wrap gap-xs bg-surface-container-low p-1 pill-shape">
                    @foreach($tabs as $key => $label)
                        <a class="px-md py-2 pill-shape font-semibold text-sm transition-all {{ $status === $key ? 'bg-white text-primary shadow-sm' : 'text-on-surface-variant hover:bg-white/50' }}"
                           href="{{ route('postulantes.index', array_filter(['search' => $search, 'status' => $key, 'sort' => $sort])) }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
                <form class="flex items-center gap-sm" action="{{ route('postulantes.index') }}" method="GET">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <span class="text-xs text-on-surface-variant font-medium">Ordenar por:</span>
                    <select class="pill-shape border-none bg-surface-container-low py-2 pl-4 pr-10 focus:ring-primary/20 cursor-pointer" name="sort" onchange="this.form.submit()">
                        <option value="fecha" @selected($sort === 'fecha')>Fecha de Registro</option>
                        <option value="nombre" @selected($sort === 'nombre')>Nombre (A-Z)</option>
                        <option value="pago" @selected($sort === 'pago')>Estado de Pago</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-[920px]">
                    <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-md py-md text-xs text-on-surface-variant uppercase tracking-widest">ID</th>
                        <th class="px-md py-md text-xs text-on-surface-variant uppercase tracking-widest">Nombre Completo</th>
                        <th class="px-md py-md text-xs text-on-surface-variant uppercase tracking-widest">Carrera</th>
                        <th class="px-md py-md text-xs text-on-surface-variant uppercase tracking-widest">Estado de Pago</th>
                        <th class="px-md py-md text-xs text-on-surface-variant uppercase tracking-widest">Documentacion</th>
                        <th class="px-md py-md text-xs text-on-surface-variant uppercase tracking-widest text-right">Acciones</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                    @forelse($postulantes as $postulante)
                        @php
                            $inscripcion = $postulante->inscripciones->first();
                            $paid = ($inscripcion->estado_pago ?? null) === 'PAGADO';
                            $rejected = $postulante->estado_postulante === 'REPROBADO';
                            $requirements = $postulante->requisitos;
                            $documentationComplete = $requirements->isNotEmpty() && $requirements->every(fn ($req) => (bool) $req->pivot->entregado);
                            $documentationStarted = $requirements->contains(fn ($req) => (bool) $req->pivot->entregado);
                            $fullName = trim($postulante->nombres.' '.$postulante->apellidos);
                            $initials = collect(explode(' ', $fullName))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
                        @endphp
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-md py-md font-semibold">{{ $postulante->numero_registro ?: $postulante->id_postulante }}</td>
                            <td class="px-md py-md">
                                <div class="flex items-center gap-sm">
                                    <div class="h-9 w-9 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">{{ $initials ?: 'P' }}</div>
                                    <span class="font-medium">{{ $fullName }}</span>
                                </div>
                            </td>
                            <td class="px-md py-md text-on-surface-variant">{{ $postulante->carrera1->nombre_carrera ?? 'No asignada' }}</td>
                            <td class="px-md py-md">
                                @if($rejected)
                                    <span class="inline-flex items-center gap-xs px-sm py-1 bg-red-100 text-red-700 pill-shape text-xs font-bold"><span class="w-2 h-2 rounded-full bg-red-500"></span>Rechazado</span>
                                @elseif($paid)
                                    <span class="inline-flex items-center gap-xs px-sm py-1 bg-green-100 text-green-700 pill-shape text-xs font-bold"><span class="w-2 h-2 rounded-full bg-green-500"></span>Confirmado</span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-sm py-1 bg-amber-100 text-amber-700 pill-shape text-xs font-bold"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Pendiente</span>
                                @endif
                            </td>
                            <td class="px-md py-md">
                                @if($documentationComplete)
                                    <span class="inline-flex items-center gap-xs px-sm py-1 bg-blue-100 text-blue-700 pill-shape text-xs font-bold"><span class="material-symbols-outlined text-[14px]">done_all</span>Completo</span>
                                @elseif($documentationStarted)
                                    <span class="inline-flex items-center gap-xs px-sm py-1 bg-amber-100 text-amber-700 pill-shape text-xs font-bold"><span class="material-symbols-outlined text-[14px]">history</span>En Revision</span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-sm py-1 bg-red-100 text-red-700 pill-shape text-xs font-bold"><span class="material-symbols-outlined text-[14px]">error</span>Incompleto</span>
                                @endif
                            </td>
                            <td class="px-md py-md text-right">
                                <div class="flex justify-end gap-xs">
                                    <a class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary/10 rounded-full" href="{{ route('postulantes.show', $postulante) }}" title="Ver Detalle"><span class="material-symbols-outlined">visibility</span></a>
                                    <a class="p-2 text-on-surface-variant hover:text-secondary hover:bg-secondary/10 rounded-full" href="{{ route('postulantes.show', $postulante) }}" title="Validar Documentos"><span class="material-symbols-outlined">verified</span></a>
                                    @if($canManage)
                                        <a class="p-2 text-on-surface-variant hover:text-tertiary hover:bg-tertiary/10 rounded-full" href="{{ route('postulantes.edit', $postulante) }}" title="Editar"><span class="material-symbols-outlined">edit</span></a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-md py-xl text-center text-on-surface-variant" colspan="6">No se encontraron postulantes registrados.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-md py-md border-t border-surface-container flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-on-surface-variant">
                    Mostrando {{ $postulantes->firstItem() ?? 0 }}-{{ $postulantes->lastItem() ?? 0 }} de {{ number_format($postulantes->total()) }} postulantes
                </p>
                <div class="flex gap-xs">
                    @if($postulantes->onFirstPage())
                        <span class="w-10 h-10 flex items-center justify-center rounded-full opacity-30"><span class="material-symbols-outlined">chevron_left</span></span>
                    @else
                        <a class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-low" href="{{ $postulantes->previousPageUrl() }}"><span class="material-symbols-outlined">chevron_left</span></a>
                    @endif
                    @foreach($postulantes->getUrlRange(max(1, $postulantes->currentPage() - 1), min($postulantes->lastPage(), $postulantes->currentPage() + 1)) as $page => $url)
                        <a class="w-10 h-10 flex items-center justify-center rounded-full font-semibold {{ $page === $postulantes->currentPage() ? 'bg-primary text-white shadow-md' : 'hover:bg-surface-container-low text-on-surface-variant' }}" href="{{ $url }}">{{ $page }}</a>
                    @endforeach
                    @if($postulantes->hasMorePages())
                        <a class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-low" href="{{ $postulantes->nextPageUrl() }}"><span class="material-symbols-outlined">chevron_right</span></a>
                    @else
                        <span class="w-10 h-10 flex items-center justify-center rounded-full opacity-30"><span class="material-symbols-outlined">chevron_right</span></span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('mobile-overlay').classList.toggle('hidden');
    }
</script>
</body>
</html>
