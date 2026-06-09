<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Recuperar Contrase&ntilde;a - Sistema CUP FICCT</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-primary-container": "#eeefff",
                        "tertiary": "#784b00",
                        "on-secondary": "#ffffff",
                        "on-surface-variant": "#434655",
                        "on-background": "#0b1c30",
                        "on-error": "#ffffff",
                        "surface-container-highest": "#d3e4fe",
                        "surface-dim": "#cbdbf5",
                        "secondary-fixed-dim": "#d2bbff",
                        "surface": "#f8f9ff",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-secondary-container": "#fffbff",
                        "secondary-container": "#8a4cfc",
                        "outline-variant": "#c3c6d7",
                        "on-primary-fixed-variant": "#003ea8",
                        "surface-container-high": "#dce9ff",
                        "primary-container": "#2563eb",
                        "primary": "#004ac6",
                        "tertiary-fixed-dim": "#ffb95f",
                        "error": "#ba1a1a",
                        "inverse-primary": "#b4c5ff",
                        "surface-container-lowest": "#ffffff",
                        "secondary": "#712ae2",
                        "secondary-fixed": "#eaddff",
                        "on-tertiary-container": "#ffeedd",
                        "on-surface": "#0b1c30",
                        "on-secondary-fixed": "#25005a",
                        "surface-container": "#e5eeff",
                        "inverse-surface": "#213145",
                        "on-primary": "#ffffff",
                        "surface-container-low": "#eff4ff",
                        "primary-fixed": "#dbe1ff",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "background": "#f8f9ff",
                        "on-tertiary": "#ffffff",
                        "on-error-container": "#93000a",
                        "tertiary-container": "#996100",
                        "on-primary-fixed": "#00174b",
                        "tertiary-fixed": "#ffddb8",
                        "outline": "#737686",
                        "surface-variant": "#d3e4fe",
                        "surface-tint": "#0053db",
                        "inverse-on-surface": "#eaf1ff",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed-variant": "#653e00",
                        "on-tertiary-fixed": "#2a1700",
                        "surface-bright": "#f8f9ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "xs": "8px",
                        "sm": "16px",
                        "md": "24px",
                        "margin-mobile": "16px",
                        "lg": "40px",
                        "margin-desktop": "48px",
                        "base": "4px",
                        "xl": "64px"
                    },
                    "fontFamily": {
                        "body-md": ["Montserrat"],
                        "headline-xl-mobile": ["Montserrat"],
                        "body-lg": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "headline-xl": ["Montserrat"],
                        "label-sm": ["Montserrat"],
                        "label-md": ["Montserrat"],
                        "headline-md": ["Montserrat"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-xl-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9ff;
            background-image: radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.05) 0%, transparent 40%),
                              radial-gradient(circle at 90% 80%, rgba(113, 42, 226, 0.05) 0%, transparent 40%);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .ambient-glow {
            box-shadow: 0 20px 40px -10px rgba(0, 74, 198, 0.08);
        }

        .glass-background {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .oval-input {
            border-radius: 9999px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .oval-input:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
        }

        .animated-gradient {
            background: linear-gradient(-45deg, #004ac6, #2563eb, #712ae2, #2563eb);
            background-size: 400% 400%;
            animation: gradient-flow 15s ease infinite;
        }

        @keyframes gradient-flow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-margin-mobile md:p-margin-desktop overflow-x-hidden">
<div class="fixed top-[-10%] right-[-10%] w-[40rem] h-[40rem] rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
<div class="fixed bottom-[-10%] left-[-10%] w-[30rem] h-[30rem] rounded-full bg-secondary/5 blur-3xl pointer-events-none"></div>

<main class="w-full max-w-lg relative z-10" id="main-canvas">
    <div class="glass-background ambient-glow border border-surface-container-high rounded-xl p-md md:p-xl flex flex-col items-center text-center transform hover:scale-[1.01] transition-transform duration-500">
        <div class="mb-lg">
            <img alt="Logo FICCT" class="w-32 h-auto object-contain drop-shadow-sm" loading="lazy" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-oZvk_q-GJCyqL3PYQhwrRuYIPZ8ACgjEPmH8I0VISb3oK8-9ditjfxxhyPGt71OZLC9d9AlEFkQcNxj2sPoNzd_RxXBFb5xSQAx9iKb63v8qnjdfXmRBZBtPzcs65QMUsejjqDEnrGvaTEEmfLsMJ6tTRbhi-a5wz-uNXf-hGv6UVMFhkUSCxBJo-m1PEAf5tYGc1eWbcwfD90ZKtrnbPDMIYo0SfZyJkJ-8F19dVWUE8aaCmUuN8iOCvaouk7B-_iN1ALL7KECe"/>
        </div>

        <div class="space-y-sm mb-lg">
            <h1 class="font-headline-md text-headline-md text-on-surface">
                Recuperar Contrase&ntilde;a
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xs mx-auto">
                Ingresa tu correo electr&oacute;nico para recibir las instrucciones de recuperaci&oacute;n.
            </p>
        </div>

        @if(session('success'))
            <div class="w-full mb-md p-sm rounded-xl bg-primary-container text-on-primary-container font-label-md text-label-md">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="w-full mb-md p-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.recover.post') }}" class="w-full space-y-md" method="POST">
            @csrf
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none text-outline group-focus-within:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]">mail</span>
                </div>
                <input class="oval-input w-full pl-[48px] pr-sm py-4 bg-surface-container-low border-outline-variant text-on-surface placeholder:text-outline font-body-md focus:border-primary focus:ring-0" name="correo" placeholder="Correo Electronico" required type="email" value="{{ old('correo') }}"/>
            </div>
            <button class="animated-gradient w-full py-4 px-md rounded-full text-on-primary font-label-md flex items-center justify-center gap-xs shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 active:scale-[0.98] transition-all duration-300" type="submit">
                <span>Enviar Instrucciones</span>
                <span class="material-symbols-outlined">arrow_forward</span>
            </button>
        </form>

        <div class="mt-lg">
            <a class="group inline-flex items-center gap-xs font-label-md text-primary hover:text-secondary transition-colors duration-300" href="{{ route('login') }}">
                <span class="material-symbols-outlined text-[18px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
                <span>Volver al Inicio de Sesi&oacute;n</span>
            </a>
        </div>
    </div>

    <footer class="mt-md text-center">
        <p class="font-label-sm text-outline-variant">
            &copy; 2024 Sistema CUP FICCT. Todos los derechos reservados.
        </p>
    </footer>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const card = document.querySelector('.glass-background');

        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = (y - centerY) / 50;
            const rotateY = (centerX - x) / 50;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.01)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale(1)';
        });
    });
</script>
</body>
</html>
