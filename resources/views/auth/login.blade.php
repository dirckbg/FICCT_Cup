<!DOCTYPE html>
<html class="light" lang="es" style="">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistema CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-dim": "#cbdbf5",
                        "surface": "#f8f9ff",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#ffb95f",
                        "error-container": "#ffdad6",
                        "background": "#f8f9ff",
                        "surface-container": "#e5eeff",
                        "tertiary": "#784b00",
                        "surface-variant": "#d3e4fe",
                        "tertiary-fixed": "#ffddb8",
                        "surface-container-highest": "#d3e4fe",
                        "on-tertiary-fixed-variant": "#653e00",
                        "on-primary-fixed-variant": "#003ea8",
                        "inverse-primary": "#b4c5ff",
                        "secondary-fixed": "#eaddff",
                        "tertiary-container": "#996100",
                        "primary": "#004ac6",
                        "on-secondary-fixed": "#25005a",
                        "secondary-fixed-dim": "#d2bbff",
                        "on-primary-container": "#eeefff",
                        "on-surface-variant": "#434655",
                        "surface-bright": "#f8f9ff",
                        "surface-container-low": "#eff4ff",
                        "on-primary": "#ffffff",
                        "primary-container": "#2563eb",
                        "on-error": "#ffffff",
                        "on-tertiary-fixed": "#2a1700",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-secondary-container": "#fffbff",
                        "primary-fixed": "#dbe1ff",
                        "surface-tint": "#0053db",
                        "on-primary-fixed": "#00174b",
                        "outline": "#737686",
                        "secondary-container": "#8a4cfc",
                        "on-tertiary-container": "#ffeedd",
                        "on-background": "#0b1c30",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "inverse-surface": "#213145",
                        "on-secondary": "#ffffff",
                        "secondary": "#712ae2",
                        "surface-container-high": "#dce9ff",
                        "on-surface": "#0b1c30",
                        "on-tertiary": "#ffffff",
                        "outline-variant": "#c3c6d7",
                        "surface-container-lowest": "#ffffff",
                        "inverse-on-surface": "#eaf1ff",
                        "error": "#ba1a1a"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-desktop": "48px",
                        "md": "24px",
                        "gutter": "24px",
                        "xl": "64px",
                        "sm": "16px",
                        "base": "4px",
                        "xs": "8px",
                        "margin-mobile": "16px",
                        "lg": "40px"
                    },
                    "fontFamily": {
                        "body-md": ["Montserrat"],
                        "label-md": ["Montserrat"],
                        "headline-xl-mobile": ["Montserrat"],
                        "body-lg": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "headline-xl": ["Montserrat"],
                        "label-sm": ["Montserrat"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "headline-xl-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
          font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .login-shell {
            min-height: 100dvh;
        }
        @media (max-height: 760px) {
            .login-shell {
                padding-top: 6px;
                padding-bottom: 6px;
            }
            .login-card {
                max-width: 420px;
            }
            .login-header {
                padding: 8px 20px;
            }
            .login-logo {
                width: 62px;
                margin-bottom: 4px;
            }
            .login-tabs {
                margin-top: 6px;
            }
            .login-form-wrap {
                padding: 0 28px 8px;
            }
            .login-form {
                gap: 8px;
            }
            .login-form input {
                padding-top: 9px;
                padding-bottom: 9px;
            }
            .login-submit,
            .login-register {
                padding-top: 11px;
                padding-bottom: 11px;
                margin-top: 0;
            }
            .login-footer {
                padding: 7px 20px;
            }
            .page-footer {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md min-h-screen w-screen flex flex-col relative overflow-x-hidden overflow-y-auto">
<div class="fixed inset-0 z-0 w-full h-full overflow-hidden">
    <img alt="Fachada de edificio academico" class="absolute inset-0 w-full h-full object-cover object-center" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAmv-67snqVmUaXe_kmeTg3VpSzez1Vj3FzsnpCgg7W5-tMuPgKMHoAwzmxAuabpGtQmEknErkfjIioWONbaQtg9nqnw-jCpsXTgHDep2ZdLV5Fx1VCrweX7WftEXXg9yYYBXX7rETvPkLyzDVmY2kQ9bqv-G9NlA4PdMnUxVn3tRktDObN4hn9wB0brkdMEb-Yd3dy5tF3eDKVj2OmzjbMGl19w1vudbm5RkbV_Kxha3JO6jF1k8x9MvvnHWF6xi55NQGxUKGra0lm"/>
    <div class="absolute inset-0 bg-gradient-to-br from-primary-container/40 to-background/60 mix-blend-multiply"></div>
    <div class="absolute inset-0 backdrop-blur-[4px]"></div>
</div>

<div class="login-shell relative z-10 flex-grow flex items-center justify-center p-margin-mobile md:p-margin-desktop" style="max-width: 1129px; width: 100%; margin: auto;">
    <main class="login-card w-full bg-surface-container-lowest/95 rounded-[2rem] shadow-[0_20px_50px_rgba(0,119,182,0.1)] border border-[#00b4d8]/20 backdrop-blur-xl mx-auto max-w-[500px]">
        <div class="login-header pb-6 flex flex-col items-center p-6">
            <img alt="Logo FICCT Institutional" class="login-logo mb-6 object-contain drop-shadow-sm w-[120px] h-auto" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAusPpcHQUm-gyXZF-XaMOtioWpcFeW5S-AJvJYTJJRkExBvYXtK71i5IKPhKMZGAP63x_H3QIPg6lD0kn74iwAkaoPD87PcELGnf0ShlqI0qvc-rnrRq6-XoTE9YPJoh0yr8QcMDgHkWYKN3iohN7S-NAodhlPn132f1a939airuC0icXHQAgkzRKuujK-hHtBXzjpzESb52kD2NHMqpd8xSeOTYPUpf1K2N-hPlU7ckxviH-jszezwDpgum2Dozf44NyKYQJaSH5k"/>
            <div class="space-y-1 text-center">
                <h1 class="font-display-lg text-headline-md text-primary-container">
                    <span class="block text-primary font-bold text-headline-lg"> CUP FICCT </span>
                </h1>
            </div>
            <div class="login-tabs flex p-1 bg-surface-container-low rounded-full mt-6 w-full max-w-[320px] mx-auto border border-outline-variant/30">
                <button class="flex-1 py-2 px-4 rounded-full text-label-md transition-all bg-[#0077b6] text-white shadow-sm" id="tab-postulante" type="button">Postulante</button>
                <button class="flex-1 py-2 px-4 rounded-full text-label-md transition-all text-on-surface/60 hover:text-on-surface" id="tab-admin" type="button">Administrador</button>
            </div>
        </div>
        <div class="login-form-wrap px-10 bg-transparent pb-6">
            <form action="{{ route('login.post') }}" class="login-form flex flex-col gap-6" method="POST">
                @csrf
                <input type="hidden" name="login_role" id="login-role" value="{{ old('login_role', 'postulante') }}">
                <div class="text-center mb-2">
                    <h2 class="text-label-md text-[#0077b6] font-bold uppercase tracking-wider" id="login-role-title">Acceso Postulante</h2>
                </div>
                @if($errors->any())
                    <div class="bg-error-container/20 border border-error/20 text-on-error-container p-3 rounded-2xl font-label-md text-label-md flex items-center gap-2 mb-2" id="error-message">
                        <span class="material-symbols-outlined text-[18px]">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-primary-container/20 border border-primary/20 text-primary p-3 rounded-2xl font-label-md text-label-md flex items-center gap-2 mb-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <div class="flex flex-col gap-2">
                    <label class="font-label-md text-on-surface/80 font-semibold" for="login">Numero de Registro o Correo</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-[#00b4d8] transition-colors">person</span>
                        <input class="w-full pl-12 pr-4 py-3.5 border border-outline-variant/60 rounded-full bg-surface-container-low focus:outline-none focus:border-[#00b4d8] focus:ring-2 focus:ring-[#00b4d8]/20 font-body-md text-on-surface transition-all placeholder:text-outline/40" id="login" name="login" placeholder="26213" required type="text" value="{{ old('login') }}"/>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <div class="flex justify-between items-center">
                        <label class="font-label-md text-on-surface/80 font-semibold" for="password">Contrasena</label>
                    </div>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-[#00b4d8] transition-colors">lock</span>
                        <input class="w-full pl-12 pr-12 py-3.5 border border-outline-variant/60 rounded-full bg-surface-container-low focus:outline-none focus:border-[#00b4d8] focus:ring-2 focus:ring-[#00b4d8]/20 font-body-md text-on-surface transition-all placeholder:text-outline/40" id="password" name="password" placeholder="********" required type="password"/>
                        <button aria-label="Ver contrasena" class="absolute right-4 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-colors focus:outline-none" id="toggle-password" type="button">
                            <span class="material-symbols-outlined text-[20px]" id="toggle-icon">visibility</span>
                        </button>
                    </div>
                    <div class="flex justify-end">
                        <a class="text-[13px] text-[#0077b6] hover:text-[#00b4d8] hover:underline transition-colors mt-1" href="{{ route('password.recover') }}">
                            <span class="material-symbols-outlined align-middle text-[16px]">help</span>
                            <span class="align-middle"></span>
                        </a>
                    </div>
                </div>
                <button class="login-submit w-full bg-[#0077b6] hover:bg-[#005a8a] active:scale-[0.98] text-white font-semibold text-body-md py-4 rounded-full transition-all flex items-center justify-center gap-3 mt-4 shadow-lg shadow-[#0077b6]/20" type="submit">
                    <span>Iniciar Sesion</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                <a class="login-register w-full border border-[#0077b6] text-[#0077b6] hover:bg-[#0077b6]/5 active:scale-[0.98] font-semibold text-body-md py-4 rounded-full transition-all flex items-center justify-center gap-3 mt-2" href="{{ route('postulantes.public.create') }}" id="registro-postulante-block">
                    <span class="material-symbols-outlined">person_add</span>
                    <span>Registro de Postulantes</span>
                </a>
            </form>
        </div>
        <div class="login-footer p-6 bg-surface-container-low/50 border-t border-outline-variant/30 text-center">
            <div class="flex flex-col items-center gap-2">
                <p class="font-label-sm text-secondary/80 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">verified_user</span>
                    Acceso exclusivo para usuarios autorizados
                </p>
                <a class="font-label-md text-primary hover:text-primary-container transition-colors font-semibold flex items-center gap-1 hover:underline" href="{{ route('password.recover') }}">
                    Problemas para ingresar? Recupera tu contrasena
                </a>
            </div>
        </div>
    </main>
</div>

<footer class="page-footer relative z-10 w-full py-4 px-margin-desktop max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-2 border-t border-outline-variant/20 bg-surface/80 backdrop-blur-sm mt-auto">
    <div class="flex gap-4"></div>
</footer>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const togglePasswordBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggle-icon');
        const tabPostulante = document.getElementById('tab-postulante');
        const tabAdmin = document.getElementById('tab-admin');
        const roleInput = document.getElementById('login-role');
        const roleTitle = document.getElementById('login-role-title');
        const registroBlock = document.getElementById('registro-postulante-block');

        const activeClasses = ['bg-[#0077b6]', 'text-white', 'shadow-sm'];
        const inactiveClasses = ['text-on-surface/60', 'hover:text-on-surface'];

        function setRole(role) {
            roleInput.value = role;
            const isPostulante = role === 'postulante';
            roleTitle.textContent = isPostulante ? 'Acceso Postulante' : 'Acceso Administrador';
            registroBlock.classList.toggle('hidden', !isPostulante);

            tabPostulante.classList.toggle(activeClasses[0], isPostulante);
            tabPostulante.classList.toggle(activeClasses[1], isPostulante);
            tabPostulante.classList.toggle(activeClasses[2], isPostulante);
            tabPostulante.classList.toggle(inactiveClasses[0], !isPostulante);
            tabPostulante.classList.toggle(inactiveClasses[1], !isPostulante);

            tabAdmin.classList.toggle(activeClasses[0], !isPostulante);
            tabAdmin.classList.toggle(activeClasses[1], !isPostulante);
            tabAdmin.classList.toggle(activeClasses[2], !isPostulante);
            tabAdmin.classList.toggle(inactiveClasses[0], isPostulante);
            tabAdmin.classList.toggle(inactiveClasses[1], isPostulante);
        }

        togglePasswordBtn.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleIcon.textContent = type === 'password' ? 'visibility' : 'visibility_off';
        });

        tabPostulante.addEventListener('click', () => setRole('postulante'));
        tabAdmin.addEventListener('click', () => setRole('administrador'));
        setRole(roleInput.value || 'postulante');
    });
</script>
</body>
</html>
