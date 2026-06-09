<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $table = 'materias';
    protected $primaryKey = 'id_materia';
    public $timestamps = false;

    protected $fillable = [
        'nombre_materia',
        'descripcion',
        'estado'
    ];

    public function asignaciones()
    {
        return $this->hasMany(AsignacionAcademica::class, 'id_materia', 'id_materia');
    }

    public function notas()
    {
        return $this->hasMany(Nota::class, 'id_materia', 'id_materia');
    }
}
