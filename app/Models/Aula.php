<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    protected $table = 'aulas';
    protected $primaryKey = 'id_aula';
    public $timestamps = false;

    protected $fillable = [
        'nombre_aula',
        'capacidad',
        'ubicacion',
        'estado'
    ];

    public function asignaciones()
    {
        return $this->hasMany(AsignacionAcademica::class, 'id_aula', 'id_aula');
    }
}
