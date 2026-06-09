<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagoInscripcion extends Model
{
    protected $table = 'pagos_inscripcion';
    protected $primaryKey = 'id_pago';
    public $timestamps = false;

    protected $fillable = [
        'id_postulante',
        'id_inscripcion',
        'stripe_session_id',
        'stripe_payment_intent_id',
        'monto',
        'moneda',
        'estado_pago',
        'fecha_pago',
        'fecha_creacion',
    ];

    public function postulante()
    {
        return $this->belongsTo(Postulante::class, 'id_postulante', 'id_postulante');
    }

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class, 'id_inscripcion', 'id_inscripcion');
    }
}
