<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTable('roles', function (Blueprint $table) {
            $table->id('id_rol');
            $table->string('nombre_rol', 80)->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamp('fecha_creacion')->useCurrent();
        });

        $this->createTable('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->foreignId('id_rol')->constrained('roles', 'id_rol')->cascadeOnUpdate();
            $table->string('nombre_completo', 160);
            $table->string('correo', 160)->unique();
            $table->string('usuario', 80)->unique();
            $table->string('ci', 30)->nullable();
            $table->string('telefono', 40)->nullable();
            $table->string('genero', 20)->nullable();
            $table->string('foto_perfil', 255)->nullable();
            $table->string('password');
            $table->boolean('estado')->default(true);
            $table->rememberToken();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->nullable();
        });

        $this->createTable('carreras', function (Blueprint $table) {
            $table->id('id_carrera');
            $table->string('nombre_carrera', 160);
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
        });

        $this->createTable('postulantes', function (Blueprint $table) {
            $table->id('id_postulante');
            $table->string('ci', 30)->unique();
            $table->string('numero_registro', 40)->nullable()->unique();
            $table->string('nombres', 120);
            $table->string('apellidos', 120);
            $table->date('fecha_nacimiento')->nullable();
            $table->string('sexo', 20)->nullable();
            $table->string('direccion', 220)->nullable();
            $table->string('telefono', 40)->nullable();
            $table->string('correo', 160)->nullable();
            $table->string('colegio_procedencia', 180)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->foreignId('id_carrera_primera_opcion')->nullable()->constrained('carreras', 'id_carrera')->nullOnDelete();
            $table->foreignId('id_carrera_segunda_opcion')->nullable()->constrained('carreras', 'id_carrera')->nullOnDelete();
            $table->string('estado_postulante', 40)->default('REGISTRADO');
            $table->timestamp('fecha_registro')->useCurrent();
        });

        $this->createTable('docentes', function (Blueprint $table) {
            $table->id('id_docente');
            $table->string('ci', 30)->unique();
            $table->string('nombre_completo', 160);
            $table->string('profesion', 120)->nullable();
            $table->string('area_especialidad', 120)->nullable();
            $table->boolean('tiene_maestria')->default(false);
            $table->boolean('tiene_diplomado')->default(false);
            $table->string('telefono', 40)->nullable();
            $table->string('correo', 160)->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamp('fecha_registro')->useCurrent();
        });

        $this->createTable('grupos', function (Blueprint $table) {
            $table->id('id_grupo');
            $table->string('codigo_grupo', 40)->unique();
            $table->string('gestion', 20);
            $table->unsignedInteger('capacidad_maxima')->default(0);
            $table->unsignedInteger('cantidad_estudiantes')->default(0);
            $table->string('estado', 30)->default('ACTIVO');
            $table->timestamp('fecha_creacion')->useCurrent();
        });

        $this->createTable('materias', function (Blueprint $table) {
            $table->id('id_materia');
            $table->string('nombre_materia', 120);
            $table->text('descripcion')->nullable();
            $table->boolean('estado')->default(true);
        });

        $this->createTable('aulas', function (Blueprint $table) {
            $table->id('id_aula');
            $table->string('nombre_aula', 80);
            $table->unsignedInteger('capacidad')->default(0);
            $table->string('ubicacion', 160)->nullable();
            $table->boolean('estado')->default(true);
        });

        $this->createTable('horarios', function (Blueprint $table) {
            $table->id('id_horario');
            $table->string('dia', 30);
            $table->time('hora_inicio');
            $table->time('hora_fin');
        });

        $this->createTable('inscripciones', function (Blueprint $table) {
            $table->id('id_inscripcion');
            $table->foreignId('id_postulante')->constrained('postulantes', 'id_postulante')->cascadeOnDelete();
            $table->string('gestion', 20);
            $table->string('estado_pago', 40)->default('PENDIENTE');
            $table->string('comprobante_pago', 220)->nullable();
            $table->string('estado_inscripcion', 40)->default('REGISTRADA');
            $table->timestamp('fecha_inscripcion')->useCurrent();
        });

        $this->createTable('requisitos', function (Blueprint $table) {
            $table->id('id_requisito');
            $table->string('nombre_requisito', 140);
            $table->text('descripcion')->nullable();
            $table->boolean('obligatorio')->default(true);
            $table->boolean('estado')->default(true);
        });

        $this->createTable('postulante_requisitos', function (Blueprint $table) {
            $table->id('id_postulante_requisito');
            $table->foreignId('id_postulante')->constrained('postulantes', 'id_postulante')->cascadeOnDelete();
            $table->foreignId('id_requisito')->constrained('requisitos', 'id_requisito')->cascadeOnDelete();
            $table->boolean('entregado')->default(false);
            $table->date('fecha_entrega')->nullable();
            $table->text('observacion')->nullable();
            $table->unique(['id_postulante', 'id_requisito']);
        });

        $this->createTable('postulante_grupo', function (Blueprint $table) {
            $table->id('id_postulante_grupo');
            $table->foreignId('id_postulante')->constrained('postulantes', 'id_postulante')->cascadeOnDelete();
            $table->foreignId('id_grupo')->constrained('grupos', 'id_grupo')->cascadeOnDelete();
            $table->timestamp('fecha_asignacion')->useCurrent();
            $table->unique(['id_postulante', 'id_grupo']);
        });

        $this->createTable('notas', function (Blueprint $table) {
            $table->id('id_nota');
            $table->foreignId('id_postulante')->constrained('postulantes', 'id_postulante')->cascadeOnDelete();
            $table->foreignId('id_materia')->constrained('materias', 'id_materia')->cascadeOnDelete();
            $table->decimal('nota1', 5, 2)->default(0);
            $table->decimal('nota2', 5, 2)->default(0);
            $table->decimal('nota3', 5, 2)->default(0);
            $table->decimal('promedio', 5, 2)->default(0);
            $table->string('estado', 40)->default('PENDIENTE');
            $table->timestamp('fecha_registro')->useCurrent();
            $table->unique(['id_postulante', 'id_materia']);
        });

        $this->createTable('asignaciones_academicas', function (Blueprint $table) {
            $table->id('id_asignacion');
            $table->foreignId('id_docente')->constrained('docentes', 'id_docente')->cascadeOnDelete();
            $table->foreignId('id_materia')->constrained('materias', 'id_materia')->cascadeOnDelete();
            $table->foreignId('id_grupo')->constrained('grupos', 'id_grupo')->cascadeOnDelete();
            $table->foreignId('id_aula')->nullable()->constrained('aulas', 'id_aula')->nullOnDelete();
            $table->foreignId('id_horario')->nullable()->constrained('horarios', 'id_horario')->nullOnDelete();
            $table->boolean('estado')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignaciones_academicas');
        Schema::dropIfExists('notas');
        Schema::dropIfExists('postulante_grupo');
        Schema::dropIfExists('postulante_requisitos');
        Schema::dropIfExists('requisitos');
        Schema::dropIfExists('inscripciones');
        Schema::dropIfExists('horarios');
        Schema::dropIfExists('aulas');
        Schema::dropIfExists('materias');
        Schema::dropIfExists('grupos');
        Schema::dropIfExists('docentes');
        Schema::dropIfExists('postulantes');
        Schema::dropIfExists('carreras');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('roles');
    }

    private function createTable(string $name, \Closure $callback): void
    {
        if (!Schema::hasTable($name)) {
            Schema::create($name, $callback);
        }
    }
};
