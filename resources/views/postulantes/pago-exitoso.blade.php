<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Pago confirmado - CUP FICCT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <style>
        :root {
            --deep-twilight: #03045e;
            --bright-teal-blue: #0077b6;
            --turquoise-surf: #00b4d8;
            --frosted-blue: #90e0ef;
            --light-cyan: #caf0f8;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f8fbff;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 text-slate-800">
    <main class="w-full max-w-xl bg-white border border-sky-100 shadow-xl p-7 md:p-10 text-center rounded-lg">
        <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-[#caf0f8] text-[#0077b6] flex items-center justify-center">
            <span class="material-symbols-outlined text-4xl">check_circle</span>
        </div>

        <p class="text-sm font-bold uppercase tracking-wider text-[#0077b6]">Sistema CUP FICCT</p>
        <h1 class="mt-2 text-2xl md:text-3xl font-bold text-[#03045e]">Pago realizado correctamente</h1>
        <p class="mt-4 leading-7 text-slate-600">
            Su inscripcion fue confirmada. Ya puede iniciar sesion en el sistema.
        </p>

        <div class="mt-6 p-4 bg-[#caf0f8]/50 border border-[#90e0ef] rounded-lg">
            <span class="block text-sm text-slate-600">Numero de registro</span>
            <strong class="block mt-1 text-3xl text-[#03045e]">{{ $numeroRegistro }}</strong>
            <span class="block mt-2 text-sm text-slate-600">Su contrasena inicial es su carnet de identidad.</span>
        </div>

        <a class="mt-7 w-full inline-flex items-center justify-center gap-2 bg-[#0077b6] hover:bg-[#03045e] text-white font-semibold px-6 py-4 rounded-full transition-colors" href="{{ route('login') }}">
            <span class="material-symbols-outlined">login</span>
            Iniciar sesion
        </a>
    </main>
</body>
</html>
