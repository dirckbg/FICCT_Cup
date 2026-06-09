<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Confirmacion de Pago - Sistema CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9ff;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .ambient-glow {
            box-shadow: 0 20px 30px rgba(0, 74, 198, 0.04);
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-container": "#996100",
                        "primary-fixed": "#dbe1ff",
                        "surface-container-lowest": "#ffffff",
                        "tertiary": "#784b00",
                        "inverse-primary": "#b4c5ff",
                        "secondary-fixed-dim": "#d2bbff",
                        "on-background": "#0b1c30",
                        "tertiary-fixed-dim": "#ffb95f",
                        "primary": "#004ac6",
                        "secondary-fixed": "#eaddff",
                        "on-primary-container": "#eeefff",
                        "secondary": "#712ae2",
                        "outline": "#737686",
                        "on-tertiary-fixed-variant": "#653e00",
                        "on-surface-variant": "#434655",
                        "on-tertiary": "#ffffff",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "inverse-on-surface": "#eaf1ff",
                        "outline-variant": "#c3c6d7",
                        "surface": "#f8f9ff",
                        "primary-container": "#2563eb",
                        "surface-container": "#e5eeff",
                        "on-tertiary-fixed": "#2a1700",
                        "background": "#f8f9ff",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#00174b",
                        "surface-container-low": "#eff4ff",
                        "inverse-surface": "#213145",
                        "secondary-container": "#8a4cfc",
                        "on-secondary-fixed": "#25005a",
                        "tertiary-fixed": "#ffddb8",
                        "surface-dim": "#cbdbf5",
                        "on-secondary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-bright": "#f8f9ff",
                        "surface-container-highest": "#d3e4fe",
                        "on-error-container": "#93000a",
                        "on-tertiary-container": "#ffeedd",
                        "error": "#ba1a1a",
                        "surface-tint": "#0053db",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-surface": "#0b1c30",
                        "on-primary": "#ffffff",
                        "surface-container-high": "#dce9ff",
                        "surface-variant": "#d3e4fe",
                        "on-secondary-container": "#fffbff",
                        "on-primary-fixed-variant": "#003ea8"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "md": "24px",
                        "xl": "64px",
                        "lg": "40px",
                        "sm": "16px",
                        "base": "4px",
                        "xs": "8px",
                        "margin-desktop": "48px",
                        "margin-mobile": "16px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-md": ["Montserrat"],
                        "body-md": ["Montserrat"],
                        "label-md": ["Montserrat"]
                    },
                    "fontSize": {
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-surface text-on-surface">
@php
    $postulante = $inscripcion->postulante;
    $gestion = $inscripcion->gestion ?: date('Y');
    $carrera = optional($postulante->carrera1)->nombre_carrera ?: 'Admision (CUP)';
@endphp

<header class="fixed top-0 left-0 right-0 z-50 bg-surface/80 backdrop-blur-md px-margin-desktop py-4 shadow-sm">
    <div class="max-w-screen-2xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-4">
            <img alt="FICCT Logo" class="h-12 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXP7qgGtq8OV1k8BkhiUdat48be9zWxEWBqMdf05orVXJFASthpXFphDoeFdFdg6YLwWfDJyXvUavap0AgvZ-YEglI74KjyPZBYXUMg0FeLjCTdp9TahBFjafJC_EVXjMq9lrXjyYVBNQ0SaftYkgRYM9aedTChpIeUmuwDZmPH82i9tFRzIrba9T3OuoaT_oDm4ZW3upuMuWXjAZ_oZ40XyfiGRU9drIlLbsciLtLEmvtqnz-s6WvcBVXL7mmoRSRYXptuDnlrA4o">
            <span class="font-headline-md text-headline-md text-primary font-bold">Sistema CUP FICCT</span>
        </div>
        <div class="hidden md:flex gap-md items-center">
            <span class="font-label-md text-label-md text-on-surface-variant">Portal del Aspirante 2024</span>
        </div>
    </div>
</header>

<main class="min-h-screen pt-32 pb-xl px-margin-mobile md:px-margin-desktop flex flex-col items-center">
    @if(session('error'))
        <div class="w-full max-w-4xl mb-md p-sm bg-error-container text-on-error-container rounded-lg flex items-start gap-sm">
            <span class="material-symbols-outlined">error</span>
            <span class="font-label-md">{{ session('error') }}</span>
        </div>
    @endif

    <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
        <div class="lg:col-span-7 flex flex-col gap-md">
            <div class="flex flex-col gap-xs mb-md">
                <h1 class="font-headline-lg text-headline-lg text-primary">Finaliza tu Postulacion</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Estas a un paso de ser parte de la Facultad de Ingenieria en Ciencias de la Computacion y Telecomunicaciones.</p>
            </div>

            <div class="bg-surface-container-lowest p-lg rounded-xl ambient-glow flex flex-col gap-md">
                <div class="flex items-center gap-sm">
                    <span class="material-symbols-outlined text-primary" style='font-variation-settings: "FILL" 1;'>payments</span>
                    <h2 class="font-headline-md text-headline-md">Instrucciones de Pago</h2>
                </div>
                <div class="space-y-sm">
                    <div class="flex gap-md items-start p-sm bg-surface-container-low rounded-lg transition-all hover:bg-surface-container">
                        <div class="bg-primary text-on-primary w-8 h-8 rounded-full flex items-center justify-center font-bold shrink-0">1</div>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface">Deposito o Transferencia Bancaria</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant text-sm">Realiza el deposito en el Banco Union a la cuenta fiscal de la UAGRM-FICCT (No 123456789).</p>
                        </div>
                    </div>
                    <div class="flex gap-md items-start p-sm bg-surface-container-low rounded-lg transition-all hover:bg-surface-container">
                        <div class="bg-primary text-on-primary w-8 h-8 rounded-full flex items-center justify-center font-bold shrink-0">2</div>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface">Pago en Linea</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant text-sm">Utiliza nuestra pasarela de pagos QR o tarjeta de debito/credito haciendo clic en 'Confirmar Pago'.</p>
                        </div>
                    </div>
                    <div class="flex gap-md items-start p-sm bg-surface-container-low rounded-lg transition-all hover:bg-surface-container">
                        <div class="bg-primary text-on-primary w-8 h-8 rounded-full flex items-center justify-center font-bold shrink-0">3</div>
                        <div>
                            <h3 class="font-label-md text-label-md text-on-surface">Validacion Automatica</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant text-sm">Una vez realizado el pago, el sistema validara tus datos automaticamente en un plazo de 24 horas.</p>
                        </div>
                    </div>
                </div>
                <div class="mt-md p-md bg-primary-container/10 border-l-4 border-primary rounded-r-lg">
                    <div class="flex gap-sm">
                        <span class="material-symbols-outlined text-primary">info</span>
                        <p class="font-body-md text-body-md text-on-surface italic">
                            Importante: Una vez confirmado tu pago, el sistema generara tu <strong>numero de registro</strong>. Ese numero sera tu usuario y tu <strong>Cedula de Identidad (CI)</strong> sera tu contrasena por defecto para ingresar al portal.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-lg">
            <div class="bg-primary text-on-primary p-lg rounded-full ambient-glow flex flex-col items-center justify-center text-center gap-xs overflow-hidden relative group">
                <div class="absolute inset-0 bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <span class="font-label-md text-label-md uppercase tracking-widest opacity-80">Monto a pagar</span>
                <div class="flex items-baseline gap-xs">
                    <span class="font-headline-lg text-5xl">700</span>
                    <span class="font-headline-md text-2xl">Bs.</span>
                </div>
                <span class="font-label-md text-label-md opacity-80">Costo de Inscripcion CUP 2026</span>
            </div>

            <div class="bg-white p-lg rounded-xl ambient-glow flex flex-col gap-md">
                <h3 class="font-headline-md text-headline-md border-b border-outline-variant pb-base">Resumen de Cuenta</h3>
                <div class="flex flex-col gap-sm">
                    <div class="flex justify-between items-center gap-sm">
                        <span class="font-body-md text-on-surface-variant">Postulante</span>
                        <span class="font-label-md text-right">{{ trim($postulante->nombres.' '.$postulante->apellidos) }}</span>
                    </div>
                    <div class="flex justify-between items-center gap-sm">
                        <span class="font-body-md text-on-surface-variant">CI</span>
                        <span class="font-label-md text-right">{{ $postulante->ci }}</span>
                    </div>
                    <div class="flex justify-between items-center gap-sm">
                        <span class="font-body-md text-on-surface-variant">Carrera</span>
                        <span class="font-label-md text-right">{{ $carrera }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-body-md text-on-surface-variant">Facultad</span>
                        <span class="font-label-md">F.I.C.C.T.</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-body-md text-on-surface-variant">Gestion</span>
                        <span class="font-label-md">II / {{ $gestion }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-body-md text-on-surface-variant">Estado</span>
                        <span class="font-label-md text-tertiary">{{ $inscripcion->estado_pago }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-sm">
                <form action="{{ route('stripe.checkout', $inscripcion->id_inscripcion) }}" method="POST">
                    @csrf
                    <button class="w-full bg-primary text-on-primary py-lg px-xl rounded-full font-label-md text-headline-md shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-sm" type="submit">
                        <span class="material-symbols-outlined" style='font-variation-settings: "FILL" 1;'>lock</span>Pagar inscripcion
                    </button>
                </form>
                <p class="text-center text-xs text-on-surface-variant">Pago seguro mediante Stripe Checkout en modo de pruebas.</p>
                <a class="bg-surface-container-high text-on-surface py-md px-xl rounded-full font-label-md text-body-md hover:bg-surface-dim transition-all flex items-center justify-center gap-sm" href="{{ route('postulantes.public.create') }}">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Volver al Registro
                </a>
            </div>
        </div>
    </div>

    <section class="mt-xl w-full max-w-4xl">
        <div class="relative w-full h-48 rounded-xl overflow-hidden group">
            <img class="w-full h-full object-cover grayscale opacity-20 transition-all duration-700 group-hover:grayscale-0 group-hover:opacity-40" data-alt="A cinematic wide shot of a futuristic university campus library with large glass windows and students studying in a quiet academic environment. The lighting is soft and natural, emphasizing a professional and focused educational atmosphere with blue accents reflecting the institutional brand." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3ktMRCxsNCOxZPLOIF0sLCEbY7rOzQ1NeUub1oJTKqe77NnwacUZ2_bdoDS9-5iiK2AFJN5fq0sHt2brKYPlV25Yu4bN_b8xF8xS6MkUtwkXYGKdYBSzimeH8nKt4szCDUeuikOBXqgMVd-2owJniU3bfgl-e9xNsFAdWroaPceGNH2JFJjuKe6eDINXnlIuyGEFysdKppu6mMs9SSxU6kvTvvap_8IYZ1Yvlx8kuQV3pfi7WAA1zaus7f2y7hjHaNv8-gopXdUxQ">
            <div class="absolute inset-0 bg-gradient-to-t from-surface via-transparent to-transparent"></div>
            <div class="absolute bottom-md left-md right-md flex flex-col">
                <span class="font-label-md text-primary font-bold">UAGRM - FICCT</span>
                <span class="font-body-md text-on-surface-variant">Formando lideres en tecnologia e innovacion.</span>
            </div>
        </div>
    </section>
</main>

<footer class="w-full py-xl px-margin-desktop bg-surface-container-highest flex flex-col md:flex-row justify-between items-center gap-md">
    <div class="flex flex-col items-center md:items-start">
        <span class="text-label-md font-bold text-primary">Sistema CUP FICCT</span>
    </div>
    <div class="flex gap-md"></div>
</footer>

<script>
    document.querySelectorAll('button').forEach(button => {
        button.addEventListener('click', function() {
            this.classList.add('scale-95');
            setTimeout(() => this.classList.remove('scale-95'), 100);
        });
    });
</script>
</body>
</html>
