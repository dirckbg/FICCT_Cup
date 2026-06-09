<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registro de Perfiles - CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9ff;
        }
        .ambient-glow {
            box-shadow: 0 20px 30px rgba(0, 74, 198, 0.04);
        }
        .pill-input {
            border-radius: 9999px;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            border-color: #E2E8F0;
        }
        .pill-input:focus {
            ring-color: #004ac6;
            border-color: #004ac6;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error-container": "#93000a",
                        "on-tertiary-container": "#ffeedd",
                        "surface-container-high": "#dce9ff",
                        "secondary-container": "#8a4cfc",
                        "surface-container-low": "#eff4ff",
                        "surface-container-highest": "#d3e4fe",
                        "secondary-fixed-dim": "#d2bbff",
                        "surface-bright": "#f8f9ff",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-fixed-variant": "#653e00",
                        "on-primary-fixed": "#00174b",
                        "secondary-fixed": "#eaddff",
                        "outline": "#737686",
                        "surface": "#f8f9ff",
                        "background": "#f8f9ff",
                        "on-primary-fixed-variant": "#003ea8",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "inverse-primary": "#b4c5ff",
                        "outline-variant": "#c3c6d7",
                        "on-error": "#ffffff",
                        "secondary": "#712ae2",
                        "primary-fixed-dim": "#b4c5ff",
                        "tertiary-fixed-dim": "#ffb95f",
                        "primary-container": "#2563eb",
                        "primary": "#004ac6",
                        "inverse-surface": "#213145",
                        "error": "#ba1a1a",
                        "tertiary": "#784b00",
                        "tertiary-container": "#996100",
                        "surface-dim": "#cbdbf5",
                        "surface-tint": "#0053db",
                        "error-container": "#ffdad6",
                        "tertiary-fixed": "#ffddb8",
                        "on-surface": "#0b1c30",
                        "on-surface-variant": "#434655",
                        "on-primary-container": "#eeefff",
                        "on-secondary-fixed": "#25005a",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#eaf1ff",
                        "primary-fixed": "#dbe1ff",
                        "on-secondary": "#ffffff",
                        "surface-variant": "#d3e4fe",
                        "on-background": "#0b1c30",
                        "on-tertiary-fixed": "#2a1700",
                        "on-secondary-container": "#fffbff",
                        "surface-container": "#e5eeff"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sm": "16px",
                        "lg": "40px",
                        "margin-desktop": "48px",
                        "gutter": "24px",
                        "md": "24px",
                        "xs": "8px",
                        "xl": "64px",
                        "margin-mobile": "16px",
                        "base": "4px"
                    },
                    "fontFamily": {
                        "body-lg": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "label-md": ["Montserrat"],
                        "headline-xl": ["Montserrat"],
                        "body-md": ["Montserrat"],
                        "headline-xl-mobile": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "label-sm": ["Montserrat"]
                    },
                    "fontSize": {
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-xl-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface">
@php
    $roleOptions = [
        'Postulante' => $roles->firstWhere('nombre_rol', 'Postulante'),
        'Docente' => $roles->firstWhere('nombre_rol', 'Docente'),
        'Coordinador' => $roles->firstWhere('nombre_rol', 'Coordinador Academico'),
        'Administrador' => $roles->firstWhere('nombre_rol', 'Administrador'),
    ];
@endphp

<aside class="fixed left-0 top-0 h-full z-40 h-screen w-72 flex-col hidden lg:flex bg-surface-container-lowest dark:bg-on-surface shadow-[20px_0_30px_rgba(0,74,198,0.04)]">
    <div class="p-lg flex flex-col items-center">
        <img alt="CUP FICCT Institutional Logo" class="w-32 h-32 object-contain mb-md" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD31JjfFdGrP-fOqjVjGKYn2S_cdeqR_y5NnBBwRt7IpS1Ly920GVmsI4EbX9ypuLHjIDfkcqX6Rw4v1U65SlSMf04faNg5d9D7e5Gr6eNmgdhAJgpFy7WNlCMPYY09nVmrTYj54B5t03nFngI046ulH5COMXKIYpmuFgr8R6gNGXNmu_myHBpWlAv5k3AsnK0HJJoOL6cvqXbp3PxZmSzRiKRRpOuMLZN1cFYkaJY54yUfGratk7PVWwOKM0uvvgWRbNYwzSMjbJ83"/>
        <div class="text-center">
            <h1 class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed">CUP FICCT</h1>
            <p class="text-label-md font-label-md text-on-surface-variant">Sistema Acad&eacute;mico</p>
        </div>
    </div>
    <nav class="mt-md flex-1 px-md space-y-base overflow-y-auto overscroll-contain">
        <a class="flex items-center px-md py-sm rounded-xl text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-primary-fixed hover:bg-surface-container-low dark:hover:bg-surface-variant transition-all duration-200 group" href="{{ route('dashboard.admin') }}">
            <span class="material-symbols-outlined mr-md">dashboard</span>
            <span class="font-label-md text-label-md">Dashboard</span>
        </a>
        <a class="flex items-center px-md py-sm rounded-xl text-primary dark:text-primary-fixed font-bold border-r-4 border-primary dark:border-primary-fixed bg-surface-container-low transition-all duration-200 scale-[1.02]" href="{{ route('usuarios.create') }}">
            <span class="material-symbols-outlined mr-md">group_add</span>
            <span class="font-label-md text-label-md">User Management</span>
        </a>
        <a class="flex items-center px-md py-sm rounded-xl text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-primary-fixed hover:bg-surface-container-low dark:hover:bg-surface-variant transition-all duration-200 group" href="{{ route('postulantes.index') }}">
            <span class="material-symbols-outlined mr-md">school</span>
            <span class="font-label-md text-label-md">Academic Programs</span>
        </a>
        <a class="flex items-center px-md py-sm rounded-xl text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-primary-fixed hover:bg-surface-container-low dark:hover:bg-surface-variant transition-all duration-200 group" href="{{ route('postulantes.index') }}">
            <span class="material-symbols-outlined mr-md">how_to_reg</span>
            <span class="font-label-md text-label-md">Enrollment</span>
        </a>
        <a class="flex items-center px-md py-sm rounded-xl text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-primary-fixed hover:bg-surface-container-low dark:hover:bg-surface-variant transition-all duration-200 group" href="#">
            <span class="material-symbols-outlined mr-md">settings</span>
            <span class="font-label-md text-label-md">Settings</span>
        </a>
    </nav>
    <div class="p-md">
        <button class="w-full py-md bg-primary-container text-on-primary-container rounded-xl font-bold flex items-center justify-center gap-xs hover:scale-[1.02] transition-transform">
            <span class="material-symbols-outlined">help</span>
            Quick Support
        </button>
    </div>
</aside>

<header class="sticky top-0 right-0 z-30 flex items-center justify-between px-lg py-sm lg:ml-72 lg:w-[calc(100%-18rem)] bg-surface dark:bg-background">
    <div class="flex items-center gap-lg">
        <div class="relative group hidden md:block">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
            <input class="w-72 pill-input bg-surface-container-low border-none focus:ring-2 focus:ring-primary" placeholder="Buscar..." type="text"/>
        </div>
        <nav class="hidden md:flex gap-md">
            <a class="text-label-md font-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ route('usuarios.index') }}">Directory</a>
            <a class="text-label-md font-label-md text-on-surface-variant hover:text-primary transition-colors" href="#">Help Center</a>
        </nav>
    </div>
    <div class="flex items-center gap-md">
        <div class="flex gap-sm">
            <button class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <button class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined">apps</span>
            </button>
        </div>
        <button class="bg-primary text-on-primary px-lg py-xs rounded-full font-label-md text-label-md hover:scale-95 transition-transform">
            Create Profile
        </button>
        <div class="w-10 h-10 rounded-full bg-surface-container-highest overflow-hidden">
            <img alt="Administrator Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgfi15UegBxh9kWJ6fGcczpYE9xQDmdS2GJyvcLtk2FQrxg68FtXGlGjjVB0UOY1R26GKZoGRg6tJmIHTFAEk_0QaBLitEMCj5hCBlM6qPg_3NjWMQvzKClB1jheZw4q5oZadmJWdqvuRE44CqA6NuMjiejTEbY0mNgfnuglOzcbznffSQ4p1patIAgj8sOxUTbIP3LiweTa8W7CSV-D0bysU2g5TtttlEF43CZcb-OHZhP_CKLLo5IfVq_hxVsHkQ20aZmrlzte2w"/>
        </div>
    </div>
</header>

<main class="lg:ml-72 p-lg min-h-screen">
    <div class="max-w-5xl mx-auto">
        <div class="mb-xl">
            <h2 class="font-headline-xl text-headline-xl text-on-surface mb-xs">Registro de Perfiles</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Cree y configure nuevas cuentas de usuario para el ecosistema acad&eacute;mico FICCT.</p>
        </div>

        @if(session('success'))
            <div class="mb-md p-md rounded-xl bg-primary-container text-on-primary-container font-label-md text-label-md">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-md p-md rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" class="grid grid-cols-1 md:grid-cols-12 gap-gutter" id="profileForm" method="POST">
            @csrf
            <div class="md:col-span-8 bg-surface-container-lowest p-lg rounded-xl ambient-glow">
                <div class="flex items-center gap-xs mb-lg">
                    <span class="material-symbols-outlined text-primary">person</span>
                    <h3 class="font-headline-md text-headline-md">Informaci&oacute;n Personal</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="space-y-base">
                        <label class="text-label-md font-label-md px-base">Nombre Completo</label>
                        <input class="w-full pill-input focus:ring-primary" name="nombre_completo" placeholder="Ej. Juan Perez" required type="text" value="{{ old('nombre_completo') }}"/>
                    </div>
                    <div class="space-y-base">
                        <label class="text-label-md font-label-md px-base">C&eacute;dula de Identidad (CI)</label>
                        <input class="w-full pill-input focus:ring-primary" name="ci" placeholder="1234567 LP" type="text" value="{{ old('ci') }}"/>
                    </div>
                    <div class="space-y-base">
                        <label class="text-label-md font-label-md px-base">Correo Electr&oacute;nico</label>
                        <input class="w-full pill-input focus:ring-primary" name="correo" placeholder="usuario@ficct.uagrm.edu.bo" required type="email" value="{{ old('correo') }}"/>
                    </div>
                    <div class="space-y-base">
                        <label class="text-label-md font-label-md px-base">Tel&eacute;fono / Celular</label>
                        <input class="w-full pill-input focus:ring-primary" name="telefono" placeholder="+591 70000000" type="tel" value="{{ old('telefono') }}"/>
                    </div>
                    <div class="space-y-base md:col-span-2">
                        <label class="text-label-md font-label-md px-base">G&eacute;nero</label>
                        <select class="w-full pill-input focus:ring-primary" name="genero">
                            <option value="">No especificado</option>
                            <option value="Masculino" @selected(old('genero') === 'Masculino')>Masculino</option>
                            <option value="Femenino" @selected(old('genero') === 'Femenino')>Femenino</option>
                            <option value="Otro" @selected(old('genero') === 'Otro')>Otro</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="md:col-span-4 bg-surface-container-high p-lg rounded-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-xs mb-lg">
                        <span class="material-symbols-outlined text-primary">badge</span>
                        <h3 class="font-headline-md text-headline-md">Asignaci&oacute;n de Rol</h3>
                    </div>
                    <p class="text-label-sm font-label-sm text-on-surface-variant mb-md">Seleccione el nivel de acceso para este usuario.</p>
                    <div class="space-y-sm">
                        @foreach($roleOptions as $label => $role)
                            @if($role)
                                <label class="flex items-center gap-md p-md bg-surface-container-lowest rounded-xl cursor-pointer hover:bg-primary-container hover:text-on-primary-container transition-colors group">
                                    <input class="text-primary focus:ring-primary" name="id_rol" type="radio" value="{{ $role->id_rol }}" @checked(old('id_rol') == $role->id_rol || ($loop->first && !old('id_rol'))) />
                                    <span class="font-label-md text-label-md">{{ $label }}</span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="md:col-span-12 bg-surface-container-lowest p-lg rounded-xl ambient-glow">
                <div class="flex items-center gap-xs mb-lg">
                    <span class="material-symbols-outlined text-primary">lock</span>
                    <h3 class="font-headline-md text-headline-md">Credenciales de Acceso</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-xl">
                    <div class="space-y-base">
                        <label class="text-label-md font-label-md px-base">Nombre de Usuario</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline-variant">alternate_email</span>
                            <input class="w-full pill-input pl-12 focus:ring-primary" name="usuario" placeholder="ej. jper01" required type="text" value="{{ old('usuario') }}"/>
                        </div>
                    </div>
                    <div class="space-y-base">
                        <label class="text-label-md font-label-md px-base">Contrase&ntilde;a Temporal</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline-variant">password</span>
                            <input class="w-full pill-input pl-12 focus:ring-primary" name="password" placeholder="********" required type="password"/>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-12 flex items-center justify-end gap-md py-lg">
                <a class="px-xl py-md rounded-full font-label-md text-label-md text-on-surface-variant hover:bg-surface-variant transition-colors" href="{{ route('usuarios.index') }}">
                    Cancelar
                </a>
                <button class="px-xl py-md bg-primary text-on-primary rounded-full font-label-md text-label-md hover:scale-[1.02] hover:shadow-lg transition-all active:scale-95" type="submit">
                    Guardar Perfil
                </button>
            </div>
        </form>

        <div class="mt-xl grid grid-cols-1 md:grid-cols-3 gap-gutter opacity-80">
            <div class="bg-surface-container p-md rounded-xl flex items-center gap-sm">
                <div class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary-container">security</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md">Acceso Seguro</p>
                    <p class="text-label-sm">Protocolo HTTPS/TLS</p>
                </div>
            </div>
            <div class="bg-surface-container p-md rounded-xl flex items-center gap-sm">
                <div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-secondary-container">sync</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md">Sincronizaci&oacute;n</p>
                    <p class="text-label-sm">Base de Datos UAGRM</p>
                </div>
            </div>
            <div class="bg-surface-container p-md rounded-xl flex items-center gap-sm">
                <div class="w-12 h-12 rounded-full bg-tertiary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-tertiary-container">verified</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md">Auditado</p>
                    <p class="text-label-sm">Registro de actividad</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const roleLabels = document.querySelectorAll('input[name="id_rol"]');
    roleLabels.forEach(radio => {
        radio.addEventListener('change', (e) => {
            document.querySelectorAll('input[name="id_rol"]').forEach(input => {
                input.closest('label').classList.remove('bg-primary-container', 'text-on-primary-container');
            });
            e.target.closest('label').classList.add('bg-primary-container', 'text-on-primary-container');
        });
        if (radio.checked) {
            radio.closest('label').classList.add('bg-primary-container', 'text-on-primary-container');
        }
    });
</script>
</body>
</html>
