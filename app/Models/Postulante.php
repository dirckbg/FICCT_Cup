<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulante extends Model
{
    protected $table = 'postulantes';
    protected $primaryKey = 'id_postulante';
    public $timestamps = false;

    protected $fillable = [
        'ci',
        'numero_registro',
        'nombres',
        'apellidos',
        'fecha_nacimiento',
        'sexo',
        'direccion',
        'telefono',
        'correo',
        'colegio_procedencia',
        'ciudad',
        'id_carrera_primera_opcion',
        'id_carrera_segunda_opcion',
        'estado_postulante'
    ];

    public function carrera1()
    {
        return $this->belongsTo(Carrera::class, 'id_carrera_primera_opcion', 'id_carrera');
    }

    public function carrera2()
    {
        return $this->belongsTo(Carrera::class, 'id_carrera_segunda_opcion', 'id_carrera');
    }

    public function requisitos()
    {
        return $this->belongsToMany(Requisito::class, 'postulante_requisitos', 'id_postulante', 'id_requisito')
                    ->withPivot('id_postulante_requisito', 'entregado', 'fecha_entrega', 'observacion');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'id_postulante', 'id_postulante');
    }

    public function notas()
    {
        return $this->hasMany(Nota::class, 'id_postulante', 'id_postulante');
    }

    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'postulante_grupo', 'id_postulante', 'id_grupo')
                    ->withPivot('id_postulante_grupo', 'fecha_asignacion');
    }
}
