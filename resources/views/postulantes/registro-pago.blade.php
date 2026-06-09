<!DOCTYPE html>
<html lang="es" style="">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registro Postulantes - Sistema CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary": "#784b00",
                        "surface-dim": "#cbdbf5",
                        "primary": "#004ac6",
                        "on-background": "#0b1c30",
                        "surface-container-high": "#dce9ff",
                        "outline": "#737686",
                        "error": "#ba1a1a",
                        "surface": "#f8f9ff",
                        "secondary-fixed": "#eaddff",
                        "on-primary": "#ffffff",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed-variant": "#653e00",
                        "surface-variant": "#d3e4fe",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed": "#2a1700",
                        "tertiary-fixed": "#ffddb8",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#00174b",
                        "on-error": "#ffffff",
                        "primary-container": "#2563eb",
                        "on-primary-container": "#eeefff",
                        "primary-fixed": "#dbe1ff",
                        "outline-variant": "#c3c6d7",
                        "surface-bright": "#f8f9ff",
                        "on-tertiary": "#ffffff",
                        "surface-container": "#e5eeff",
                        "tertiary-container": "#996100",
                        "secondary-container": "#8a4cfc",
                        "on-secondary-fixed-variant": "#5a00c6",
                        "surface-tint": "#0053db",
                        "surface-container-low": "#eff4ff",
                        "on-secondary-fixed": "#25005a",
                        "secondary": "#712ae2",
                        "tertiary-fixed-dim": "#ffb95f",
                        "inverse-surface": "#213145",
                        "on-secondary-container": "#fffbff",
                        "inverse-on-surface": "#eaf1ff",
                        "on-surface-variant": "#434655",
                        "surface-container-lowest": "#ffffff",
                        "inverse-primary": "#b4c5ff",
                        "on-primary-fixed-variant": "#003ea8",
                        "secondary-fixed-dim": "#d2bbff",
                        "on-surface": "#0b1c30",
                        "surface-container-highest": "#d3e4fe",
                        "background": "#f8f9ff",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-tertiary-container": "#ffeedd"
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
                        "base": "4px",
                        "margin-mobile": "16px",
                        "xs": "8px",
                        "xl": "64px",
                        "gutter": "24px",
                        "margin-desktop": "48px",
                        "md": "24px"
                    },
                    "fontFamily": {
                        "headline-xl-mobile": ["Montserrat"],
                        "body-lg": ["Montserrat"],
                        "label-md": ["Montserrat"],
                        "body-md": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "label-sm": ["Montserrat"],
                        "headline-xl": ["Montserrat"],
                        "headline-md": ["Montserrat"]
                    },
                    "fontSize": {
                        "headline-xl-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .form-container {
            box-shadow: 0 20px 40px rgba(0, 74, 198, 0.08);
        }
        input, select {
            transition: all 0.2s ease-in-out;
        }
        input:focus, select:focus {
            box-shadow: 0 0 0 3px rgba(0, 74, 198, 0.1);
            outline: none;
            border-color: #004ac6;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary via-primary-container to-secondary min-h-screen flex items-center justify-center p-margin-mobile md:p-margin-desktop">
<main class="w-full max-w-4xl">
    <div class="bg-white dark:bg-on-background rounded-xl md:rounded-xl form-container p-lg md:p-xl animate-fade-in transition-all duration-300">
        <div class="flex flex-col items-center mb-lg text-center">
            <img alt="Logo Institucional FICCT" class="w-24 md:w-32 mb-sm h-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAG0HFSCpD0nRgkANWMfNbnx1UHFDAYhitgjGiWAN5iyNF8kUxKXCjn6ACBVMk6ZqGay4AlS8byqr9zADHTjjpMOpXfi97gk4hScohYen1Es55GuXfXEDHV0RE-gOqnUuLeVSimXOrAcAqxLXiZnQVvC_mllnaNToEt0J5145rPDWqzH9LIyRWFt_GmxvuUvNZXRc2Z4qPtdKIKunfrp3rgSsWroEAh5PfejsudUyhstLP1ck1yyikELOeg1g4f8_WnJuZSeDHF0umc">
            <h1 class="font-headline-md text-headline-md-mobile md:text-headline-md text-primary mb-base">Registro de Postulante</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">Unete a la comunidad academica de la FICCT</p>
        </div>

        @if($errors->any())
            <div class="mb-md p-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="space-y-lg" id="registrationForm" action="{{ route('postulantes.public.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <div class="flex items-center gap-xs mb-md border-b border-outline-variant/30 pb-base">
                    <span class="material-symbols-outlined text-primary">person</span>
                    <h2 class="font-label-md text-label-md text-primary uppercase tracking-wider">Informacion Personal</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Nombre Completo</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="nombre_completo" placeholder="Ej. Juan Perez" required type="text" value="{{ old('nombre_completo') }}">
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Cedula de Identidad (CI)</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="ci" placeholder="Numero de documento" required type="text" value="{{ old('ci') }}">
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Fecha de Nacimiento</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="fecha_nacimiento" required type="date" value="{{ old('fecha_nacimiento') }}">
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Genero</label>
                        <select class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface appearance-none" name="sexo" required>
                            <option disabled selected value="">Seleccione su genero</option>
                            <option value="M" @selected(old('sexo') === 'M')>Masculino</option>
                            <option value="F" @selected(old('sexo') === 'F')>Femenino</option>
                            <option value="O" @selected(old('sexo') === 'O')>Otro</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-xs mb-md border-b border-outline-variant/30 pb-base">
                    <span class="material-symbols-outlined text-primary">contact_mail</span>
                    <h2 class="font-label-md text-label-md text-primary uppercase tracking-wider">Informacion de Contacto</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                    <div class="md:col-span-1 flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Correo Electronico</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="correo" placeholder="usuario@ejemplo.com" required type="email" value="{{ old('correo') }}">
                    </div>
                    <div class="md:col-span-1 flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Telefono / WhatsApp</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="telefono" placeholder="+591 XXXXXXXX" required type="tel" value="{{ old('telefono') }}">
                    </div>
                    <div class="md:col-span-1 flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Direccion</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="direccion" placeholder="Barrio, Calle #..." required type="text" value="{{ old('direccion') }}">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-xl">
                <div class="space-y-md">
                    <div class="flex items-center gap-xs mb-md border-b border-outline-variant/30 pb-base">
                        <span class="material-symbols-outlined text-primary">school</span>
                        <h2 class="font-label-md text-label-md text-primary uppercase tracking-wider">Academico</h2>
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Colegio de Procedencia</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="colegio_procedencia" placeholder="Nombre de la institucion" required type="text" value="{{ old('colegio_procedencia') }}">
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Ano de Egreso</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" name="anio_egreso" max="{{ date('Y') }}" min="1950" placeholder="YYYY" required type="number" value="{{ old('anio_egreso') }}">
                    </div>
                </div>

                <div class="space-y-md">
                    <div class="flex items-center gap-xs mb-md border-b border-outline-variant/30 pb-base">
                        <span class="material-symbols-outlined text-primary">account_tree</span>
                        <h2 class="font-label-md text-label-md text-primary uppercase tracking-wider">Eleccion</h2>
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Carrera Principal</label>
                        <select class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface appearance-none" name="id_carrera_primera_opcion" required>
                            <option disabled selected value="">Seleccione carrera</option>
                            @foreach($carreras as $carrera)
                                <option value="{{ $carrera->id_carrera }}" @selected(old('id_carrera_primera_opcion') == $carrera->id_carrera)>{{ $carrera->nombre_carrera }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Segunda Carrera (Opcional)</label>
                        <select class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface appearance-none" name="id_carrera_segunda_opcion">
                            <option selected value="">Seleccione segunda carrera</option>
                            @foreach($carreras as $carrera)
                                <option value="{{ $carrera->id_carrera }}" @selected(old('id_carrera_segunda_opcion') == $carrera->id_carrera)>{{ $carrera->nombre_carrera }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-xs mb-md border-b border-outline-variant/30 pb-base">
                    <span class="material-symbols-outlined text-primary">description</span>
                    <h2 class="font-label-md text-label-md text-primary uppercase tracking-wider">Documentacion</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Cedula de Identidad (Imagen)</label>
                        <div class="relative">
                            <input accept="image/*" class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface w-full file:mr-4 file:py-0 file:px-0 file:border-0 file:bg-transparent file:text-primary file:font-bold" name="doc_ci" type="file">
                            <span class="material-symbols-outlined absolute right-6 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-50">image</span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Titulo de Bachiller (Imagen o PDF)</label>
                        <div class="relative">
                            <input accept="image/*,.pdf" class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface w-full file:mr-4 file:py-0 file:px-0 file:border-0 file:bg-transparent file:text-primary file:font-bold" name="doc_bachiller" type="file">
                            <span class="material-symbols-outlined absolute right-6 top-1/2 -translate-y-1/2 text-on-surface-variant opacity-50">upload_file</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-xs mb-md border-b border-outline-variant/30 pb-base">
                    <span class="material-symbols-outlined text-primary">payments</span>
                    <h2 class="font-label-md text-label-md text-primary uppercase tracking-wider">Pago de Inscripcion</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                    <div class="flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Metodo</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" readonly value="Pasarela CUP FICCT">
                    </div>
                    <div class="md:col-span-2 flex flex-col gap-base">
                        <label class="font-label-sm text-label-sm px-4">Estado</label>
                        <input class="bg-surface rounded-full px-6 py-4 border border-outline-variant font-body-md text-body-md text-on-surface" readonly value="Pago simulado listo para confirmar">
                    </div>
                </div>
                <div class="flex justify-center mt-lg">
                    <button class="w-full md:w-auto min-w-[280px] bg-primary hover:bg-primary-container text-on-primary rounded-full px-lg py-4 flex items-center justify-center gap-sm font-label-md text-label-md transform active:scale-95 transition-all shadow-lg hover:shadow-xl" type="submit">
                        Registrarse y Proceder al Pago <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-col items-center gap-md pt-md">
                <p class="font-body-md text-label-sm text-on-surface-variant text-center max-w-md px-4">
                    <span class="font-bold text-primary">Nota:</span> Su numero de Cedula de Identidad (CI) sera su contrasena de acceso por defecto.
                </p>
                <a class="font-label-md text-label-md text-primary hover:text-primary-container transition-colors flex items-center gap-base group" href="{{ route('login') }}">
                    Ya tienes cuenta? <span class="font-bold underline group-hover:no-underline">Inicia sesion</span>
                </a>
            </div>
        </form>
    </div>
    <footer class="mt-lg text-center opacity-80"></footer>
</main>
<script>
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement.classList.add('scale-[1.01]');
        });
        input.addEventListener('blur', () => {
            input.parentElement.classList.remove('scale-[1.01]');
        });
    });
</script>
</body>
</html>
