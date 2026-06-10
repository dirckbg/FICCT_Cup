<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Administrador' => 'Gestion completa del sistema',
            'Asistente Academico' => 'Registro y revision de postulantes',
            'Coordinador Academico' => 'Gestion academica del CUP',
            'Docente' => 'Registro de notas',
            'Postulante' => 'Consulta de estado personal',
            'Autoridad Academica' => 'Reportes y seguimiento',
        ];

        foreach ($roles as $name => $description) {
            DB::table('roles')->updateOrInsert(
                ['nombre_rol' => $name],
                [
                    'descripcion' => $description,
                    'estado' => true,
                    'fecha_creacion' => now(),
                ]
            );
        }

        $password = env('ADMIN_PASSWORD');

        if (!$password) {
            $this->command?->warn('ADMIN_PASSWORD no definido; no se creo el usuario administrador inicial.');

            return;
        }

        $username = env('ADMIN_USERNAME', 'admin');
        $email = env('ADMIN_EMAIL', 'admin@cupficct.local');

        if (DB::table('usuarios')->where('usuario', $username)->exists()) {
            return;
        }

        DB::table('usuarios')->insert([
            'id_rol' => DB::table('roles')->where('nombre_rol', 'Administrador')->value('id_rol'),
            'nombre_completo' => env('ADMIN_NAME', 'Administrador CUP FICCT'),
            'correo' => $email,
            'usuario' => $username,
            'password' => Hash::make($password),
            'estado' => true,
            'fecha_creacion' => now(),
            'fecha_actualizacion' => now(),
        ]);
    }
}
