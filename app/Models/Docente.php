<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'docentes';
    protected $primaryKey = 'id_docente';
    public $timestamps = false;

    protected $fillable = [
        'ci',
        'nombre_completo',
        'profesion',
        'area_especialidad',
        'tiene_maestria',
        'tiene_diplomado',
        'telefono',
        'correo',
        'estado',
        'fecha_registro'
    ];

    public function asignaciones()
    {
        return $this->hasMany(AsignacionAcademica::class, 'id_docente', 'id_docente');
    }
}
