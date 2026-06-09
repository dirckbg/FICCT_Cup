<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CUP FICCT - Registro de Usuario</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface-variant": "#434655",
                        "on-primary": "#ffffff",
                        "on-primary-fixed-variant": "#003ea8",
                        "inverse-on-surface": "#eaf1ff",
                        "background": "#f8f9ff",
                        "on-error": "#ffffff",
                        "on-secondary": "#ffffff",
                        "on-error-container": "#93000a",
                        "error": "#ba1a1a",
                        "outline-variant": "#c3c6d7",
                        "on-primary-container": "#eeefff",
                        "surface-container": "#e5eeff",
                        "on-primary-fixed": "#00174b",
                        "surface-container-highest": "#d3e4fe",
                        "on-surface": "#0b1c30",
                        "surface-bright": "#f8f9ff",
                        "tertiary-fixed-dim": "#ffb95f",
                        "tertiary": "#784b00",
                        "surface": "#f8f9ff",
                        "outline": "#737686",
                        "inverse-primary": "#b4c5ff",
                        "surface-tint": "#0053db",
                        "surface-dim": "#cbdbf5",
                        "inverse-surface": "#213145",
                        "error-container": "#ffdad6",
                        "surface-variant": "#d3e4fe",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-container": "#fffbff",
                        "tertiary-fixed": "#ffddb8",
                        "tertiary-container": "#996100",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-tertiary-fixed-variant": "#653e00",
                        "surface-container-low": "#eff4ff",
                        "secondary": "#712ae2",
                        "primary-fixed": "#dbe1ff",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "on-background": "#0b1c30",
                        "surface-container-high": "#dce9ff",
                        "secondary-fixed": "#eaddff",
                        "primary": "#004ac6",
                        "on-tertiary-container": "#ffeedd",
                        "secondary-fixed-dim": "#d2bbff",
                        "secondary-container": "#8a4cfc",
                        "on-tertiary": "#ffffff",
                        "primary-container": "#2563eb",
                        "on-tertiary-fixed": "#2a1700",
                        "on-secondary-fixed": "#25005a"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xs": "8px",
                        "margin-desktop": "48px",
                        "gutter": "24px",
                        "xl": "64px",
                        "margin-mobile": "16px",
                        "lg": "40px",
                        "base": "4px",
                        "sm": "16px",
                        "md": "24px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Montserrat"],
                        "body-md": ["Montserrat"],
                        "label-sm": ["Montserrat"],
                        "headline-xl": ["Montserrat"],
                        "label-md": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "headline-xl-mobile": ["Montserrat"],
                        "body-lg": ["Montserrat"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-xl-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9ff;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .ambient-glow {
            box-shadow: 0 20px 30px -10px rgba(37, 99, 235, 0.08);
        }
        .canvas-gradient {
            background: radial-gradient(circle at top right, #e5eeff 0%, #f8f9ff 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center canvas-gradient p-margin-mobile md:p-margin-desktop">
@php
    $preferredRoles = ['Postulante', 'Docente', 'Administrador'];
    $roleList = $roles->filter(fn ($role) => in_array($role->nombre_rol, $preferredRoles))->values();
    if ($roleList->isEmpty()) {
        $roleList = $roles;
    }
@endphp

<div class="w-full max-w-[500px] bg-surface-container-lowest rounded-xl ambient-glow p-lg md:p-xl flex flex-col items-center animate-in fade-in slide-in-from-bottom-4 duration-700">
    <div class="mb-lg">
        <img alt="CUP FICCT Logo" class="h-24 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiQzk9lWF1BjOimLGiL0bkKxTLfP1E90GPGhj1OKafjb3m8AYS7YrjkcMi5dW8-mI93TPQEvk-yN7W1Vsf3L42PWr07UzPHmnmQojO8v_HRHkikJjOYhdtr69axMhBEg4QBD8S1_08A3lyFNleJ1-oes_lkMjnvmJ5S2ErmryvpfCRVViV3bcsWvib3PQ7H2tKvqQa9mjIQkzL7ukbD6GfL0aNvWJ0KPdZm8qTHIsCTqJ6wclv-TZxXDahUEtw7wztzIpX790HQSAU"/>
    </div>

    <div class="text-center mb-lg">
        <h1 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Crear Cuenta</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">&Uacute;nete al portal acad&eacute;mico de CUP FICCT</p>
    </div>

    @if($errors->any())
        <div class="w-full mb-md rounded-xl bg-error-container text-on-error-container p-sm font-label-md text-label-md">
            {{ $errors->first() }}
        </div>
    @endif

    <form class="w-full space-y-md" action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="space-y-base">
            <label class="font-label-md text-label-md text-on-surface px-sm" for="name">Nombre Completo</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-outline">person</span>
                <input class="w-full h-14 pl-xl pr-sm bg-surface rounded-full border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all font-body-md text-body-md" id="name" name="nombre_completo" placeholder="Ej. Juan Perez" required type="text" value="{{ old('nombre_completo') }}"/>
            </div>
        </div>

        <div class="space-y-base">
            <label class="font-label-md text-label-md text-on-surface px-sm" for="email">Correo Electr&oacute;nico</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-outline">mail</span>
                <input class="w-full h-14 pl-xl pr-sm bg-surface rounded-full border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all font-body-md text-body-md" id="email" name="correo" placeholder="usuario@ejemplo.com" required type="email" value="{{ old('correo') }}"/>
            </div>
        </div>

        <div class="space-y-base">
            <label class="font-label-md text-label-md text-on-surface px-sm" for="user-type">Tipo de Usuario</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-outline">group</span>
                <select class="w-full h-14 pl-xl pr-sm bg-surface rounded-full border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all font-body-md text-body-md appearance-none" id="user-type" name="id_rol" required>
                    @foreach($roleList as $role)
                        <option value="{{ $role->id_rol }}" @selected(old('id_rol') == $role->id_rol)>{{ $role->nombre_rol }}</option>
                    @endforeach
                </select>
                <span class="material-symbols-outlined absolute right-sm top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-sm">
            <div class="space-y-base">
                <label class="font-label-md text-label-md text-on-surface px-sm" for="password">Contrase&ntilde;a</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-outline">lock</span>
                    <input class="w-full h-14 pl-xl pr-sm bg-surface rounded-full border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all font-body-md text-body-md" id="password" name="password" placeholder="********" required type="password"/>
                </div>
            </div>
            <div class="space-y-base">
                <label class="font-label-md text-label-md text-on-surface px-sm" for="confirm-password">Confirmar</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-outline">lock_reset</span>
                    <input class="w-full h-14 pl-xl pr-sm bg-surface rounded-full border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all font-body-md text-body-md" id="confirm-password" name="password_confirmation" placeholder="********" required type="password"/>
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-sm px-sm pt-xs">
            <input class="w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary transition-all" id="terms" name="terms" type="checkbox" value="1" required/>
            <label class="font-label-md text-label-md text-on-surface-variant cursor-pointer" for="terms">
                Acepto los <span class="text-primary font-bold">T&eacute;rminos y Condiciones</span>
            </label>
        </div>

        <button class="group w-full h-14 bg-primary text-on-primary rounded-full font-label-md text-label-md flex items-center justify-center space-x-xs hover:scale-[1.02] active:scale-95 transition-all duration-300 shadow-md" type="submit">
            <span>Registrarse</span>
            <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
        </button>
    </form>

    <div class="mt-lg text-center">
        <p class="font-body-md text-body-md text-on-surface-variant">
            &iquest;Ya tienes cuenta?
            <a class="text-primary font-bold hover:underline underline-offset-4 transition-all" href="{{ route('login') }}">Iniciar Sesi&oacute;n</a>
        </p>
    </div>
</div>

<div class="fixed -top-xl -right-xl w-xl h-xl bg-primary-container/20 rounded-full blur-[100px] -z-10"></div>
<div class="fixed -bottom-xl -left-xl w-xl h-xl bg-secondary-container/20 rounded-full blur-[100px] -z-10"></div>
<script>
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement.querySelector('.material-symbols-outlined').style.color = '#004ac6';
        });
        input.addEventListener('blur', () => {
            input.parentElement.querySelector('.material-symbols-outlined').style.color = '#737686';
        });
    });
</script>
</body>
</html>
