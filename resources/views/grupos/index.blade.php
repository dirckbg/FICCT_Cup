<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestión de Grupos - CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "outline-variant": "#c3c6d7", "surface-container-high": "#dce9ff",
                        "on-surface-variant": "#434655", secondary: "#712ae2", background: "#f8f9ff",
                        "on-primary-container": "#eeefff", "primary-container": "#2563eb",
                        "secondary-fixed": "#eaddff", surface: "#f8f9ff", primary: "#004ac6",
                        "on-surface": "#0b1c30", "surface-container-low": "#eff4ff",
                        "tertiary-fixed": "#ffddb8", "on-primary": "#ffffff", outline: "#737686",
                        "surface-container-lowest": "#ffffff", error: "#ba1a1a",
                        "error-container": "#ffdad6", tertiary: "#784b00"
                    },
                    borderRadius: { DEFAULT: "1rem", lg: "2rem", xl: "3rem", full: "9999px" },
                    spacing: { base: "4px", lg: "40px", gutter: "24px", xs: "8px", sm: "16px", xl: "64px", md: "24px" },
                    fontFamily: { sans: ["Montserrat"] }
                }
            }
        };
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .ambient-glow { box-shadow: 0 20px 30px rgba(0, 74, 198, .04); }
        #menu-overlay.hidden, .modal.hidden { display: none; }
        @media (max-width: 1023px) {
            #sidebar { transform: translateX(-100%); transition: transform .3s ease; }
            #sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-background text-on-surface min-h-screen overflow-x-hidden">
@php
    $user = auth()->user();
    $profilePhoto = $user->foto_perfil ? asset('storage/'.$user->foto_perfil) : null;
    $turnos = ['todos' => 'Todos', 'manana' => 'Mañana', 'tarde' => 'Tarde', 'noche' => 'Noche'];
@endphp

<div class="fixed inset-0 bg-on-surface/20 backdrop-blur-sm z-50 hidden lg:hidden" id="menu-overlay" onclick="toggleMenu()"></div>
<nav class="fixed left-0 top-0 h-screen w-72 flex flex-col p-md bg-surface-container-low shadow-sm z-[60]" id="sidebar">
    <div class="flex items-center justify-between lg:justify-start gap-4 mb-xl px-2">
        <div class="flex items-center gap-4">
            <img alt="Sistema CUP FICCT Logo" class="w-12 h-12 object-contain rounded-lg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhsiZDTDor_AH6MCeDBVwH3d8N9KPWggx7C4VQhPAbFcFDEjVayjX7jImF_zVHORf6_xQsSbWmSNJreSqBf7qZ4pqdHtw_j8MpMCs1AldJOaIUA1NzUrzlQVNvu86QFzVOuV2KfLBeTqi9LuFPVTOTnMKQ_Y-cuDv05UBg97h9LeMmS-h_nfVrt8X5QD4Xo5wWbYt5mYjafni8r0JPSry-3mzvELZ4WviIs7-KQzmmi6c61YfsNdZy84hPD2QKyVe7IzPi0VYomAYZ">
            <div><h1 class="text-2xl font-bold text-primary">CUP FICCT</h1><p class="text-xs text-on-surface-variant">Admin Dashboard</p></div>
        </div>
        <button class="lg:hidden p-2 rounded-full" type="button" onclick="toggleMenu()"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div class="flex-1 min-h-0 flex flex-col gap-2 overflow-y-auto">
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high" href="{{ route('dashboard.admin') }}"><span class="material-symbols-outlined">dashboard</span>Panel Principal</a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high" href="{{ route('usuarios.index') }}"><span class="material-symbols-outlined">group</span>Gestión de usuarios</a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full bg-primary-container text-on-primary-container font-semibold" href="{{ route('grupos.index') }}"><span class="material-symbols-outlined">group</span>Gestión de grupos</a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high" href="{{ route('postulantes.index') }}"><span class="material-symbols-outlined">person_add</span>Gestión de postulantes</a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high" href="{{ route('notas.index') }}"><span class="material-symbols-outlined">quiz</span>Exámenes y notas</a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high" href="{{ route('reportes.index') }}"><span class="material-symbols-outlined">assessment</span>Reportes</a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high" href="#"><span class="material-symbols-outlined">rule</span>Asistencias</a>
    </div>
    <form class="pt-4 border-t border-outline-variant/30" action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="w-full flex items-center gap-3 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high" type="submit"><span class="material-symbols-outlined">logout</span>Cerrar sesión</button>
    </form>
</nav>

<main class="min-h-screen lg:ml-72">
    <header class="flex justify-between items-center h-20 px-4 md:px-xl bg-surface sticky top-0 z-40 shadow-sm md:shadow-none">
        <div class="flex items-center gap-4">
            <button class="lg:hidden p-2 rounded-full" type="button" onclick="toggleMenu()"><span class="material-symbols-outlined">menu</span></button>
            <form class="relative hidden sm:block w-72 lg:w-96" action="{{ route('grupos.index') }}" method="GET">
                <input name="turno" type="hidden" value="{{ $turno }}">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input class="w-full pl-12 pr-4 py-2.5 bg-surface-container-low border border-outline-variant/50 rounded-full focus:border-primary" name="search" placeholder="Buscar..." value="{{ $search }}">
            </form>
        </div>
        <a class="flex items-center gap-4" href="{{ route('profile.show') }}">
            <div class="hidden md:flex flex-col items-end"><span class="text-sm font-semibold">{{ $user->nombre_completo }}</span><span class="text-xs text-on-surface-variant">CUP Portal</span></div>
            <div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant/30 flex items-center justify-center bg-primary-fixed text-primary font-bold">
                @if($profilePhoto)<img alt="{{ $user->nombre_completo }}" class="w-full h-full object-cover" src="{{ $profilePhoto }}">@else{{ strtoupper(substr($user->nombre_completo ?? 'A', 0, 1)) }}@endif
            </div>
        </a>
    </header>

    <div class="p-4 md:p-lg">
        @if(session('success'))<div class="mb-5 p-4 rounded-2xl bg-green-100 text-green-800 font-semibold">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="mb-5 p-4 rounded-2xl bg-error-container text-error font-semibold">{{ $errors->first() }}</div>@endif

        <section class="mb-xl">
            <h2 class="text-3xl md:text-5xl font-bold mb-xs">Gestión de Grupos</h2>
            <p class="text-base md:text-lg text-on-surface-variant max-w-2xl">Administración de horarios, aulas y asignación de estudiantes por grupo para el ciclo académico actual.</p>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-gutter mb-xl">
            <div class="bg-white p-md rounded-lg ambient-glow">
                <div class="flex justify-between mb-sm"><span class="material-symbols-outlined text-primary bg-blue-100 p-xs rounded-full">group_work</span><span class="text-xs text-primary bg-primary/10 px-xs py-1 rounded-full">+{{ $stats['creados_mes'] }} este mes</span></div>
                <p class="text-sm text-on-surface-variant">Total Grupos</p><p class="text-3xl font-semibold">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-md rounded-lg ambient-glow border-l-4 border-error">
                <div class="flex justify-between mb-sm"><span class="material-symbols-outlined text-error bg-error-container p-xs rounded-full">person_off</span><span class="text-xs text-error bg-error/10 px-xs py-1 rounded-full">Atención</span></div>
                <p class="text-sm text-on-surface-variant">Grupos sin Docente</p><p class="text-3xl font-semibold">{{ $stats['sin_docente'] }}</p>
            </div>
            <div class="bg-white p-md rounded-lg ambient-glow">
                <div class="flex justify-between mb-sm"><span class="material-symbols-outlined text-secondary bg-secondary-fixed p-xs rounded-full">groups_3</span><span class="text-xs text-secondary bg-secondary/10 px-xs py-1 rounded-full">Estable</span></div>
                <p class="text-sm text-on-surface-variant">Promedio Estudiantes</p><p class="text-3xl font-semibold">{{ $stats['promedio_estudiantes'] }}</p>
            </div>
            <div class="bg-white p-md rounded-lg ambient-glow">
                <div class="flex justify-between mb-sm"><span class="material-symbols-outlined text-tertiary bg-tertiary-fixed p-xs rounded-full">meeting_room</span><span class="text-xs text-tertiary bg-tertiary/10 px-xs py-1 rounded-full">{{ $stats['total_aulas'] ? round($stats['aulas_ocupadas'] / $stats['total_aulas'] * 100) : 0 }}% Capacidad</span></div>
                <p class="text-sm text-on-surface-variant">Aulas Ocupadas</p><p class="text-3xl font-semibold">{{ $stats['aulas_ocupadas'] }}</p>
            </div>
        </section>

        <section class="bg-white rounded-xl ambient-glow overflow-hidden">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center p-md border-b border-outline-variant gap-md">
                <div class="flex bg-surface-container-low p-xs rounded-full overflow-x-auto max-w-full">
                    @foreach($turnos as $key => $label)
                        <a class="px-md py-xs rounded-full text-sm font-semibold whitespace-nowrap {{ $turno === $key ? 'text-on-primary-container bg-primary-container shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}" href="{{ route('grupos.index', array_filter(['search' => $search, 'turno' => $key])) }}">{{ $label }}</a>
                    @endforeach
                </div>
                <div class="flex gap-sm w-full md:w-auto">
                    <a class="flex items-center justify-center gap-xs px-md py-sm bg-surface-container-high text-on-surface-variant font-semibold rounded-full" href="#filtros"><span class="material-symbols-outlined text-sm">filter_list</span>Más Filtros</a>
                    <button class="flex items-center justify-center gap-xs px-lg py-sm bg-primary text-white font-semibold rounded-full shadow-lg flex-1" type="button" onclick="openCreateModal()"><span class="material-symbols-outlined">add</span>Nuevo Grupo</button>
                </div>
            </div>

            <div class="overflow-x-auto pb-4">
                <table class="w-full text-left border-collapse min-w-[960px]">
                    <thead><tr class="bg-surface-container-low/50">
                        @foreach(['ID Grupo','Materia','Docente','Aula','Horario','Cupos','Acciones'] as $heading)<th class="px-md py-md text-sm text-on-surface-variant {{ $heading === 'Acciones' ? 'text-center' : '' }}">{{ $heading }}</th>@endforeach
                    </tr></thead>
                    <tbody class="divide-y divide-blue-50">
                    @forelse($grupos as $grupo)
                        @php
                            $assignment = $grupo->asignaciones->first();
                            $capacity = max(1, $grupo->capacidad_maxima);
                            $students = $grupo->postulantes_count;
                            $percent = min(100, (int) round($students / $capacity * 100));
                            $teacher = $assignment?->docente?->nombre_completo;
                            $initials = $teacher ? collect(explode(' ', $teacher))->filter()->take(2)->map(fn($part) => strtoupper(substr($part, 0, 1)))->implode('') : '';
                            $schedule = $assignment?->horario;
                            $scheduleLabel = $schedule ? $schedule->dia.' '.substr($schedule->hora_inicio, 0, 5).'-'.substr($schedule->hora_fin, 0, 5) : 'Sin horario';
                            $detailsData = [
                                'codigo' => $grupo->codigo_grupo,
                                'gestion' => $grupo->gestion,
                                'materia' => $assignment?->materia?->nombre_materia ?? 'Sin asignar',
                                'docente' => $teacher ?? 'Sin asignar',
                                'aula' => $assignment?->aula?->nombre_aula ?? 'Sin aula',
                                'horario' => $scheduleLabel,
                                'cupos' => $students.'/'.$capacity,
                                'estado' => $grupo->estado,
                            ];
                            $editData = [
                                'id' => $grupo->id_grupo,
                                'codigo_grupo' => $grupo->codigo_grupo,
                                'gestion' => $grupo->gestion,
                                'capacidad_maxima' => $grupo->capacidad_maxima,
                                'estado' => $grupo->estado,
                                'id_docente' => $assignment?->id_docente,
                                'id_materia' => $assignment?->id_materia,
                                'id_aula' => $assignment?->id_aula,
                                'id_horario' => $assignment?->id_horario,
                            ];
                        @endphp
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-md py-md text-sm text-primary font-bold">{{ $grupo->codigo_grupo }}</td>
                            <td class="px-md py-md"><span class="block text-sm font-semibold">{{ $assignment?->materia?->nombre_materia ?? 'Sin asignar' }}</span><span class="text-xs text-outline">MAT-{{ str_pad($assignment?->id_materia ?? 0, 3, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="px-md py-md">
                                @if($teacher)<div class="flex items-center gap-xs"><div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">{{ $initials }}</div><span class="text-sm">{{ $teacher }}</span></div>
                                @else<div class="flex items-center gap-xs text-error italic"><div class="w-8 h-8 rounded-full bg-error-container flex items-center justify-center"><span class="material-symbols-outlined text-sm">warning</span></div><span class="text-sm">Sin asignar</span></div>@endif
                            </td>
                            <td class="px-md py-md text-sm">{{ $assignment?->aula?->nombre_aula ?? 'Sin aula' }}</td>
                            <td class="px-md py-md"><span class="px-sm py-xs bg-surface-container-high rounded-full text-xs text-on-surface-variant">{{ $scheduleLabel }}</span></td>
                            <td class="px-md py-md"><div class="w-full max-w-[120px]"><div class="flex justify-between mb-xs"><span class="text-xs text-on-surface-variant">{{ $students }}/{{ $capacity }}</span><span class="text-xs {{ $percent >= 100 ? 'text-error' : 'text-primary' }} font-bold">{{ $percent }}%</span></div><div class="w-full bg-blue-100 h-2 rounded-full overflow-hidden"><div class="{{ $percent >= 100 ? 'bg-error' : 'bg-primary' }} h-full rounded-full" style="width: {{ $percent }}%"></div></div></div></td>
                            <td class="px-md py-md"><div class="flex justify-center gap-base">
                                <button class="p-xs text-on-surface-variant hover:text-primary rounded-full" type="button" title="Ver detalle" onclick='openDetails({{ \Illuminate\Support\Js::from($detailsData) }})'><span class="material-symbols-outlined">visibility</span></button>
                                <button class="p-xs text-on-surface-variant hover:text-secondary rounded-full" type="button" title="Editar" onclick='openEditModal({{ \Illuminate\Support\Js::from($editData) }})'><span class="material-symbols-outlined">edit</span></button>
                                <form action="{{ route('grupos.destroy', $grupo) }}" method="POST" onsubmit="return confirm('¿Eliminar este grupo y sus asignaciones?')">@csrf @method('DELETE')<button class="p-xs text-on-surface-variant hover:text-error rounded-full" type="submit" title="Eliminar"><span class="material-symbols-outlined">delete</span></button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="px-md py-xl text-center text-on-surface-variant" colspan="7">No se encontraron grupos registrados.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap justify-between items-center gap-3 p-md bg-surface-container-low/30">
                <p class="text-xs text-on-surface-variant">Mostrando {{ $grupos->firstItem() ?? 0 }}-{{ $grupos->lastItem() ?? 0 }} de {{ $grupos->total() }} grupos</p>
                <div class="flex items-center gap-xs">
                    @if(!$grupos->onFirstPage())<a class="w-10 h-10 flex items-center justify-center rounded-full border border-outline-variant" href="{{ $grupos->previousPageUrl() }}"><span class="material-symbols-outlined text-sm">chevron_left</span></a>@endif
                    @foreach($grupos->getUrlRange(max(1, $grupos->currentPage()-1), min($grupos->lastPage(), $grupos->currentPage()+1)) as $page => $url)<a class="w-10 h-10 flex items-center justify-center rounded-full border border-outline-variant {{ $page === $grupos->currentPage() ? 'bg-primary text-white' : '' }}" href="{{ $url }}">{{ $page }}</a>@endforeach
                    @if($grupos->hasMorePages())<a class="w-10 h-10 flex items-center justify-center rounded-full border border-outline-variant" href="{{ $grupos->nextPageUrl() }}"><span class="material-symbols-outlined text-sm">chevron_right</span></a>@endif
                </div>
            </div>
        </section>
    </div>
</main>

<div class="modal fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-on-surface/40 backdrop-blur-sm" id="group-modal">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl max-h-[92vh] overflow-y-auto">
        <div class="flex justify-between items-center p-md border-b border-outline-variant"><h3 class="text-2xl font-semibold" id="modal-title">Nuevo Grupo</h3><button type="button" onclick="closeModal('group-modal')"><span class="material-symbols-outlined">close</span></button></div>
        <form class="p-md grid grid-cols-1 sm:grid-cols-2 gap-4" id="group-form" action="{{ route('grupos.store') }}" method="POST">
            @csrf
            <div><label class="block text-xs font-semibold mb-1">Código del grupo</label><input class="w-full rounded-xl border-outline-variant" name="codigo_grupo" required></div>
            <div><label class="block text-xs font-semibold mb-1">Gestión</label><input class="w-full rounded-xl border-outline-variant" name="gestion" value="{{ now()->year }}" required></div>
            <div><label class="block text-xs font-semibold mb-1">Capacidad máxima</label><input class="w-full rounded-xl border-outline-variant" min="1" name="capacidad_maxima" type="number" value="40" required></div>
            <div><label class="block text-xs font-semibold mb-1">Estado</label><select class="w-full rounded-xl border-outline-variant" name="estado"><option>ACTIVO</option><option>INACTIVO</option></select></div>
            <div><label class="block text-xs font-semibold mb-1">Materia</label><select class="w-full rounded-xl border-outline-variant" name="id_materia"><option value="">Sin asignar</option>@foreach($materias as $materia)<option value="{{ $materia->id_materia }}">{{ $materia->nombre_materia }}</option>@endforeach</select></div>
            <div><label class="block text-xs font-semibold mb-1">Docente</label><select class="w-full rounded-xl border-outline-variant" name="id_docente"><option value="">Sin asignar</option>@foreach($docentes as $docente)<option value="{{ $docente->id_docente }}">{{ $docente->nombre_completo }}</option>@endforeach</select></div>
            <div><label class="block text-xs font-semibold mb-1">Aula</label><select class="w-full rounded-xl border-outline-variant" name="id_aula"><option value="">Sin aula</option>@foreach($aulas as $aula)<option value="{{ $aula->id_aula }}">{{ $aula->nombre_aula }}</option>@endforeach</select></div>
            <div><label class="block text-xs font-semibold mb-1">Horario</label><select class="w-full rounded-xl border-outline-variant" name="id_horario"><option value="">Sin horario</option>@foreach($horarios as $horario)<option value="{{ $horario->id_horario }}">{{ $horario->dia }} {{ substr($horario->hora_inicio,0,5) }}-{{ substr($horario->hora_fin,0,5) }}</option>@endforeach</select></div>
            <div class="sm:col-span-2 flex justify-end gap-3 mt-3"><button class="px-5 py-3 rounded-full bg-surface-container-high font-semibold" type="button" onclick="closeModal('group-modal')">Cancelar</button><button class="px-6 py-3 rounded-full bg-primary text-white font-semibold" type="submit">Guardar Grupo</button></div>
        </form>
    </div>
</div>

<div class="modal fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-on-surface/40 backdrop-blur-sm" id="details-modal">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg"><div class="flex justify-between items-center p-md border-b border-outline-variant"><h3 class="text-2xl font-semibold">Detalle del Grupo</h3><button type="button" onclick="closeModal('details-modal')"><span class="material-symbols-outlined">close</span></button></div><dl class="p-md grid grid-cols-2 gap-4" id="details-content"></dl></div>
</div>

<script>
    function toggleMenu() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('menu-overlay').classList.toggle('hidden');
    }
    function openModal(id) { const modal = document.getElementById(id); modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.style.overflow = 'hidden'; }
    function closeModal(id) { const modal = document.getElementById(id); modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.style.overflow = ''; }
    function setField(name, value) { document.querySelector(`#group-form [name="${name}"]`).value = value ?? ''; }
    function openCreateModal() {
        const form = document.getElementById('group-form');
        form.reset(); form.action = @json(route('grupos.store'));
        document.getElementById('modal-title').textContent = 'Nuevo Grupo';
        document.getElementById('method-field')?.remove();
        setField('gestion', @json((string) now()->year)); setField('capacidad_maxima', 40); setField('estado', 'ACTIVO');
        openModal('group-modal');
    }
    function openEditModal(group) {
        const form = document.getElementById('group-form');
        form.action = @json(url('/grupos')) + '/' + group.id;
        document.getElementById('modal-title').textContent = 'Editar Grupo';
        document.getElementById('method-field')?.remove();
        form.insertAdjacentHTML('afterbegin', '<input id="method-field" type="hidden" name="_method" value="PUT">');
        Object.entries(group).forEach(([key, value]) => { if (key !== 'id' && form.elements[key]) setField(key, value); });
        openModal('group-modal');
    }
    function openDetails(group) {
        document.getElementById('details-content').innerHTML = Object.entries(group).map(([key, value]) => `<div><dt class="text-xs uppercase text-outline font-semibold">${key.replace('_',' ')}</dt><dd class="mt-1 font-semibold">${value}</dd></div>`).join('');
        openModal('details-modal');
    }
    @if($errors->any()) document.addEventListener('DOMContentLoaded', openCreateModal); @endif
</script>
</body>
</html>
