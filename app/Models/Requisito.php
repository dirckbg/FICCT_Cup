<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Requisito extends Model
{
    protected $table = 'requisitos';
    protected $primaryKey = 'id_requisito';
    public $timestamps = false;

    protected $fillable = [
        'nombre_requisito',
        'descripcion',
        'obligatorio',
        'estado'
    ];

    public function postulantes()
    {
        return $this->belongsToMany(Postulante::class, 'postulante_requisitos', 'id_requisito', 'id_postulante')
                    ->withPivot('id_postulante_requisito', 'entregado', 'fecha_entrega', 'observacion');
    }
}
