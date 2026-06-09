<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Carrera;

class ReporteController extends Controller
{
    /**
     * Display reporting center dashboard with query results
     */
    public function index(Request $request)
    {
        $tipo = $request->input('tipo', 'postulantes');
        $carreraNombre = $request->input('carrera');

        // Fetch careers for filter options
        $carreras = Carrera::where('estado', true)->get();
        
        $data = collect();

        switch ($tipo) {
            case 'postulantes':
                // Query vista_postulantes view
                $data = DB::table('vista_postulantes')
                    ->orderBy('apellidos', 'asc')
                    ->get();
                break;

            case 'notas':
                // Query vista_notas_postulantes view
                $data = DB::table('vista_notas_postulantes')
                    ->orderBy('postulante', 'asc')
                    ->get();
                break;

            case 'aprobados':
                // Query vista_postulantes view for approved
                $data = DB::table('vista_postulantes')
                    ->where('estado_postulante', 'APROBADO')
                    ->orderBy('apellidos', 'asc')
                    ->get();
                break;

            case 'reprobados':
                // Query vista_postulantes view for failed
                $data = DB::table('vista_postulantes')
                    ->where('estado_postulante', 'REPROBADO')
                    ->orderBy('apellidos', 'asc')
                    ->get();
                break;

            case 'carrera':
                // Query vista_postulantes view filtered by career
                $data = DB::table('vista_postulantes')
                    ->when($carreraNombre, function ($query, $carreraNombre) {
                        return $query->where('carrera_primera_opcion', $carreraNombre);
                    })
                    ->orderBy('apellidos', 'asc')
                    ->get();
                break;
        }

        return view('reportes.index', compact('tipo', 'data', 'carreras', 'carreraNombre'));
    }
}
