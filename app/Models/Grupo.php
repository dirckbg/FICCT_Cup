<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'grupos';
    protected $primaryKey = 'id_grupo';
    public $timestamps = false;

    protected $fillable = [
        'codigo_grupo',
        'gestion',
        'capacidad_maxima',
        'cantidad_estudiantes',
        'estado',
        'fecha_creacion'
    ];

    public function asignaciones()
    {
        return $this->hasMany(AsignacionAcademica::class, 'id_grupo', 'id_grupo');
    }

    public function postulantes()
    {
        return $this->belongsToMany(Postulante::class, 'postulante_grupo', 'id_grupo', 'id_postulante')
                    ->withPivot('id_postulante_grupo', 'fecha_asignacion');
    }
}
