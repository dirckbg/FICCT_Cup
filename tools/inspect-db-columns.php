<?php

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tables = [
    'roles',
    'usuarios',
    'carreras',
    'postulantes',
    'docentes',
    'grupos',
    'materias',
    'aulas',
    'horarios',
    'inscripciones',
    'requisitos',
    'postulante_requisitos',
    'postulante_grupo',
    'notas',
    'asignaciones_academicas',
];

$placeholders = implode(',', array_fill(0, count($tables), '?'));
$rows = Illuminate\Support\Facades\DB::select(
    "select table_name, column_name
     from information_schema.columns
     where table_schema = 'public'
       and table_name in ($placeholders)
     order by table_name, ordinal_position",
    $tables
);

$out = [];
foreach ($rows as $row) {
    $out[$row->table_name][] = $row->column_name;
}

echo json_encode($out, JSON_PRETTY_PRINT).PHP_EOL;
