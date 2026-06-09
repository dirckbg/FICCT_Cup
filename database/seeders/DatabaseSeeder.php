<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $roles = [
            ['id_rol' => 1, 'nombre_rol' => 'Administrador', 'descripcion' => 'Gestion completa del sistema'],
            ['id_rol' => 2, 'nombre_rol' => 'Asistente Academico', 'descripcion' => 'Registro y revision de postulantes'],
            ['id_rol' => 3, 'nombre_rol' => 'Coordinador Academico', 'descripcion' => 'Gestion academica del CUP'],
            ['id_rol' => 4, 'nombre_rol' => 'Docente', 'descripcion' => 'Registro de notas'],
            ['id_rol' => 5, 'nombre_rol' => 'Postulante', 'descripcion' => 'Consulta de estado personal'],
            ['id_rol' => 6, 'nombre_rol' => 'Autoridad Academica', 'descripcion' => 'Reportes y seguimiento'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['id_rol' => $role['id_rol']],
                $role + ['estado' => true, 'fecha_creacion' => $now]
            );
        }

        DB::table('usuarios')->updateOrInsert(
            ['usuario' => 'admin'],
            [
                'id_rol' => 1,
                'nombre_completo' => 'Administrador CUP FICCT',
                'correo' => 'admin@cupficct.local',
                'password' => Hash::make('admin123'),
                'estado' => true,
                'fecha_creacion' => $now,
                'fecha_actualizacion' => $now,
            ]
        );

        DB::table('usuarios')->updateOrInsert(
            ['usuario' => '100001'],
            [
                'id_rol' => 5,
                'nombre_completo' => 'Lucia Vargas Rojas',
                'correo' => '100001@example.test',
                'password' => Hash::make('postulante123'),
                'estado' => true,
                'fecha_creacion' => $now,
                'fecha_actualizacion' => $now,
            ]
        );

        $carreras = [
            ['id_carrera' => 1, 'nombre_carrera' => 'Ingenieria en Sistemas', 'descripcion' => 'Carrera FICCT', 'estado' => true],
            ['id_carrera' => 2, 'nombre_carrera' => 'Ingenieria Informatica', 'descripcion' => 'Carrera FICCT', 'estado' => true],
            ['id_carrera' => 3, 'nombre_carrera' => 'Redes y Telecomunicaciones', 'descripcion' => 'Carrera FICCT', 'estado' => true],
        ];

        foreach ($carreras as $carrera) {
            DB::table('carreras')->updateOrInsert(
                ['id_carrera' => $carrera['id_carrera']],
                $carrera
            );
        }

        $materias = ['Matematica', 'Fisica', 'Lenguaje', 'Computacion'];
        foreach ($materias as $index => $nombre) {
            DB::table('materias')->updateOrInsert(
                ['id_materia' => $index + 1],
                ['nombre_materia' => $nombre, 'descripcion' => 'Materia del Curso Preuniversitario', 'estado' => true]
            );
        }

        DB::table('docentes')->updateOrInsert(
            ['ci' => '9001001'],
            [
                'nombre_completo' => 'Maria Gutierrez',
                'profesion' => 'Ingeniera',
                'area_especialidad' => 'Matematica',
                'tiene_maestria' => true,
                'tiene_diplomado' => true,
                'telefono' => '70000001',
                'correo' => 'maria.gutierrez@cupficct.local',
                'estado' => true,
                'fecha_registro' => $now,
            ]
        );

        DB::table('grupos')->updateOrInsert(
            ['codigo_grupo' => 'CUP-A'],
            [
                'gestion' => (string) now()->year,
                'capacidad_maxima' => 40,
                'cantidad_estudiantes' => 3,
                'estado' => 'ACTIVO',
                'fecha_creacion' => $now,
            ]
        );

        $postulantes = [
            ['ci' => '100001', 'nombres' => 'Lucia', 'apellidos' => 'Vargas Rojas', 'estado_postulante' => 'REGISTRADO', 'id_carrera_primera_opcion' => 1],
            ['ci' => '100002', 'nombres' => 'Diego', 'apellidos' => 'Mamani Soto', 'estado_postulante' => 'APROBADO', 'id_carrera_primera_opcion' => 2],
            ['ci' => '100003', 'nombres' => 'Camila', 'apellidos' => 'Rivera Paz', 'estado_postulante' => 'OBSERVADO', 'id_carrera_primera_opcion' => 1],
            ['ci' => '100004', 'nombres' => 'Mateo', 'apellidos' => 'Suarez Flores', 'estado_postulante' => 'REPROBADO', 'id_carrera_primera_opcion' => 3],
        ];

        foreach ($postulantes as $postulante) {
            DB::table('postulantes')->updateOrInsert(
                ['ci' => $postulante['ci']],
                $postulante + [
                    'fecha_nacimiento' => '2006-01-15',
                    'sexo' => 'N/A',
                    'direccion' => 'Santa Cruz de la Sierra',
                    'telefono' => '70000000',
                    'correo' => strtolower($postulante['ci']).'@example.test',
                    'colegio_procedencia' => 'Colegio local',
                    'ciudad' => 'Santa Cruz',
                    'id_carrera_segunda_opcion' => 2,
                ]
            );
        }

        $grupoId = DB::table('grupos')->where('codigo_grupo', 'CUP-A')->value('id_grupo');
        DB::table('postulantes')->orderBy('id_postulante')->limit(4)->get()->each(function ($postulante) use ($grupoId, $now) {
            DB::table('inscripciones')->updateOrInsert(
                ['id_postulante' => $postulante->id_postulante, 'gestion' => (string) now()->year],
                [
                    'estado_pago' => 'PAGADO',
                    'estado_inscripcion' => 'REGISTRADA',
                    'fecha_inscripcion' => $now,
                ]
            );

            DB::table('postulante_grupo')->updateOrInsert(
                ['id_postulante' => $postulante->id_postulante, 'id_grupo' => $grupoId],
                ['fecha_asignacion' => $now]
            );
        });

        $requisitos = [
            ['id_requisito' => 1, 'nombre_requisito' => 'Fotocopia de carnet', 'descripcion' => 'Documento de identidad vigente'],
            ['id_requisito' => 2, 'nombre_requisito' => 'Certificado de nacimiento', 'descripcion' => 'Documento original o copia legalizada'],
            ['id_requisito' => 3, 'nombre_requisito' => 'Comprobante de pago', 'descripcion' => 'Pago de derecho de inscripcion'],
            ['id_requisito' => 4, 'nombre_requisito' => 'Fotografia 4x4', 'descripcion' => 'Fotografia actualizada'],
        ];

        foreach ($requisitos as $requisito) {
            DB::table('requisitos')->updateOrInsert(
                ['id_requisito' => $requisito['id_requisito']],
                $requisito + ['obligatorio' => true, 'estado' => true]
            );
        }

        $lucia = DB::table('postulantes')->where('ci', '100001')->first();
        if ($lucia) {
            foreach ([1, 2, 3, 4] as $requisitoId) {
                DB::table('postulante_requisitos')->updateOrInsert(
                    ['id_postulante' => $lucia->id_postulante, 'id_requisito' => $requisitoId],
                    [
                        'entregado' => $requisitoId !== 4,
                        'fecha_entrega' => $requisitoId !== 4 ? now()->toDateString() : null,
                        'observacion' => $requisitoId !== 4 ? 'Validado' : 'Pendiente de entrega',
                    ]
                );
            }

            foreach ([1, 2, 3, 4] as $materiaId) {
                DB::table('notas')->updateOrInsert(
                    ['id_postulante' => $lucia->id_postulante, 'id_materia' => $materiaId],
                    [
                        'nota1' => 0,
                        'nota2' => 0,
                        'nota3' => 0,
                        'promedio' => 0,
                        'estado' => 'PENDIENTE',
                        'fecha_registro' => $now,
                    ]
                );
            }
        }
    }
}
