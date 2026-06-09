<?php

namespace App\Services;

use App\Models\Inscripcion;
use App\Models\Postulante;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PostulanteAccessService
{
    public function confirmPaidInscription(Inscripcion $inscripcion): string
    {
        return DB::transaction(function () use ($inscripcion) {
            $postulante = $inscripcion->postulante;
            $numeroRegistro = $postulante->numero_registro ?: $this->generateRegistrationNumber($inscripcion);

            $postulante->update([
                'numero_registro' => $numeroRegistro,
                'estado_postulante' => 'INSCRITO',
            ]);

            $inscripcion->update([
                'estado_pago' => 'PAGADO',
                'comprobante_pago' => $inscripcion->comprobante_pago ?: 'Stripe Checkout',
                'estado_inscripcion' => 'INSCRITO',
            ]);

            $rolPostulante = Rol::where('nombre_rol', 'Postulante')->firstOrFail();
            $usuario = Usuario::where('correo', $postulante->correo)
                ->orWhere('usuario', $postulante->ci)
                ->orWhere('usuario', $numeroRegistro)
                ->first();

            $data = [
                'id_rol' => $rolPostulante->id_rol,
                'nombre_completo' => trim($postulante->nombres.' '.$postulante->apellidos),
                'correo' => $postulante->correo,
                'usuario' => $numeroRegistro,
                'password' => Hash::make($postulante->ci),
                'estado' => true,
            ];

            $usuario ? $usuario->update($data) : Usuario::create($data);

            return $numeroRegistro;
        });
    }

    private function generateRegistrationNumber(Inscripcion $inscripcion): string
    {
        $seed = 26000 + (int) $inscripcion->id_inscripcion;

        do {
            $candidate = (string) $seed;
            $existsInPostulantes = Postulante::where('numero_registro', $candidate)
                ->where('id_postulante', '!=', $inscripcion->id_postulante)
                ->exists();
            $existsInUsuarios = Usuario::where('usuario', $candidate)->exists();
            $seed++;
        } while ($existsInPostulantes || $existsInUsuarios);

        return $candidate;
    }
}
