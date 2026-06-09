<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;
use App\Models\Postulante;
use App\Models\Docente;
use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Aula;
use App\Models\AsignacionAcademica;
use App\Models\Nota;
use App\Models\Carrera;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function admin()
    {
        $totalPostulantes = Postulante::count();
        $aprobados = Postulante::where('estado_postulante', 'APROBADO')->count();
        $reprobados = Postulante::where('estado_postulante', 'REPROBADO')->count();
        $registrados = Postulante::where('estado_postulante', 'REGISTRADO')->count();
        $observados = Postulante::where('estado_postulante', 'OBSERVADO')->count();

        $stats = [
            'total_usuarios' => Usuario::count(),
            'total_postulantes' => $totalPostulantes,
            'total_docentes' => Docente::count(),
            'total_grupos' => Grupo::count(),
            'aprobados' => $aprobados,
            'reprobados' => $reprobados,
            'registrados' => $registrados,
            'observados' => $observados,
            'materias' => Materia::count(),
            'inscripciones' => DB::table('inscripciones')->count(),
        ];

        $progress = $totalPostulantes > 0
            ? round((($aprobados + $reprobados) / $totalPostulantes) * 100)
            : 0;

        $recentPostulantes = Postulante::query()
            ->select('id_postulante', 'nombres', 'apellidos', 'estado_postulante', 'fecha_registro')
            ->orderByDesc('id_postulante')
            ->limit(3)
            ->get();

        $quickActions = [
            [
                'label' => 'Registrar postulante',
                'url' => url('/postulantes/create'),
                'icon' => 'fas fa-user-plus',
            ],
            [
                'label' => 'Buscar postulante',
                'url' => url('/postulantes'),
                'icon' => 'fas fa-search',
            ],
            [
                'label' => 'Gestionar usuarios',
                'url' => url('/usuarios'),
                'icon' => 'fas fa-users-cog',
            ],
            [
                'label' => 'Registrar notas',
                'url' => url('/notas'),
                'icon' => 'fas fa-clipboard-list',
            ],
            [
                'label' => 'Ver reportes',
                'url' => url('/reportes'),
                'icon' => 'fas fa-chart-column',
            ],
            [
                'label' => 'Asignar grupos',
                'url' => url('/grupos'),
                'icon' => 'fas fa-layer-group',
            ],
        ];

        return view('dashboard.admin', compact('stats', 'progress', 'recentPostulantes', 'quickActions'));
    }

    /**
     * Asistente Dashboard
     */
    public function asistente()
    {
        // Lists recent applicants and statistics
        $recentPostulantes = Postulante::orderBy('id_postulante', 'desc')->limit(5)->get();
        $stats = [
            'total_postulantes' => Postulante::count(),
            'registrados' => Postulante::where('estado_postulante', 'REGISTRADO')->count(),
            'observados' => Postulante::where('estado_postulante', 'OBSERVADO')->count(),
        ];

        return view('dashboard.asistente', compact('recentPostulantes', 'stats'));
    }

    /**
     * Coordinador Dashboard
     */
    public function coordinador()
    {
        $stats = [
            'total_postulantes' => Postulante::count(),
            'grupos_habilitados' => Grupo::where('estado', 'ACTIVO')->count(),
            'docentes_asignados' => AsignacionAcademica::where('estado', true)->distinct('id_docente')->count('id_docente'),
            'materias_programadas' => Materia::where('estado', true)->count(),
            'aulas_disponibles' => Aula::where('estado', true)->count(),
            'evaluaciones_registradas' => Nota::count(),
        ];

        return view('dashboard.coordinador', compact('stats'));
    }

    /**
     * Docente Dashboard
     */
    public function docente()
    {
        $user = Auth::user();
        
        // Find matching docente by email
        $docente = Docente::where('correo', $user->correo)->first();

        if (!$docente) {
            // Fallback: If no docente by email, look up by CI or matching name
            $docente = Docente::where('ci', $user->usuario)->first();
        }

        if (!$docente) {
            return view('dashboard.docente', [
                'docente' => null,
                'stats' => [
                    'grupos_asignados' => 0,
                    'postulantes_asignados' => 0,
                    'evaluaciones_registradas' => 0,
                    'notas_pendientes' => 0,
                    'promedio_general' => 0,
                ],
                'grupos' => collect(),
            ]);
        }

        // Get academic assignments
        $asignaciones = AsignacionAcademica::where('id_docente', $docente->id_docente)->get();
        $groupIds = $asignaciones->pluck('id_grupo')->unique()->toArray();
        $materiaIds = $asignaciones->pluck('id_materia')->unique()->toArray();

        // Count assigned groups
        $gruposAsignadosCount = count($groupIds);

        // Count assigned students in those groups
        $postulantesAsignadosCount = DB::table('postulante_grupo')
            ->whereIn('id_grupo', $groupIds)
            ->distinct('id_postulante')
            ->count('id_postulante');

        // Fetch grades for those students in assigned subjects
        $evaluacionesRegistradas = Nota::whereIn('id_materia', $materiaIds)
            ->whereExists(function($query) use ($groupIds) {
                $query->select(DB::raw(1))
                    ->from('postulante_grupo')
                    ->whereColumn('postulante_grupo.id_postulante', 'notas.id_postulante')
                    ->whereIn('postulante_grupo.id_grupo', $groupIds);
            })->count();

        // Calculate Average Grade
        $promedioGeneral = Nota::whereIn('id_materia', $materiaIds)
            ->whereExists(function($query) use ($groupIds) {
                $query->select(DB::raw(1))
                    ->from('postulante_grupo')
                    ->whereColumn('postulante_grupo.id_postulante', 'notas.id_postulante')
                    ->whereIn('postulante_grupo.id_grupo', $groupIds);
            })->avg('promedio');

        $stats = [
            'grupos_asignados' => $gruposAsignadosCount,
            'postulantes_asignados' => $postulantesAsignadosCount,
            'evaluaciones_registradas' => $evaluacionesRegistradas,
            'notas_pendientes' => max(0, $postulantesAsignadosCount * count($materiaIds) - $evaluacionesRegistradas),
            'promedio_general' => round($promedioGeneral ?? 0, 2),
            'comunicados_nuevos' => 3
        ];

        return view('dashboard.docente', compact('docente', 'stats', 'asignaciones'));
    }

    /**
     * Postulante Dashboard
     */
    public function postulante()
    {
        $user = Auth::user();
        
        // Find matching applicant by email
        $postulante = Postulante::where('correo', $user->correo)->first();

        if (!$postulante) {
            // Fallback to CI
            $postulante = Postulante::where('ci', $user->usuario)->first();
        }

        if (!$postulante) {
            return view('dashboard.postulante', [
                'postulante' => null,
                'inscripcion' => null,
                'requisitos' => collect(),
                'grupo' => null,
                'notas' => collect(),
                'progresoRequisitos' => 0,
                'progresoGeneral' => 0,
                'promedioFinal' => null,
            ]);
        }

        // Fetch enrollment
        $inscripcion = $postulante->inscripciones()->first();

        // Fetch requirements checklist
        $requisitos = DB::table('postulante_requisitos')
            ->join('requisitos', 'postulante_requisitos.id_requisito', '=', 'requisitos.id_requisito')
            ->where('postulante_requisitos.id_postulante', $postulante->id_postulante)
            ->select('requisitos.nombre_requisito', 'requisitos.obligatorio', 'postulante_requisitos.entregado', 'postulante_requisitos.fecha_entrega', 'postulante_requisitos.observacion')
            ->get();

        // Fetch assigned group
        $grupo = $postulante->grupos()->first();

        // Fetch subjects grades
        $notas = $postulante->notas()->with('materia')->get();

        $totalRequisitos = $requisitos->count();
        $requisitosEntregados = $requisitos->where('entregado', true)->count();
        $progresoRequisitos = $totalRequisitos > 0
            ? round(($requisitosEntregados / $totalRequisitos) * 100)
            : 0;

        $progresoGeneral = round(collect([
            $postulante ? 25 : 0,
            $inscripcion ? 25 : 0,
            $progresoRequisitos > 0 ? 25 : 0,
            $grupo ? 25 : 0,
        ])->sum());

        $promedioFinal = $notas->count() > 0 ? round($notas->avg('promedio'), 2) : null;

        return view('dashboard.postulante', compact(
            'postulante',
            'inscripcion',
            'requisitos',
            'grupo',
            'notas',
            'progresoRequisitos',
            'progresoGeneral',
            'promedioFinal'
        ));
    }

    /**
     * Autoridad Dashboard
     */
    public function autoridad()
    {
        $stats = [
            'total_postulantes' => Postulante::count(),
            'aprobados' => Postulante::where('estado_postulante', 'APROBADO')->count(),
            'reprobados' => Postulante::where('estado_postulante', 'REPROBADO')->count(),
            'por_carrera' => DB::table('postulantes')
                ->join('carreras', 'postulantes.id_carrera_primera_opcion', '=', 'carreras.id_carrera')
                ->select('carreras.nombre_carrera', DB::raw('count(*) as cantidad'))
                ->groupBy('carreras.nombre_carrera')
                ->get(),
            'por_grupo' => DB::table('postulante_grupo')
                ->join('grupos', 'postulante_grupo.id_grupo', '=', 'grupos.id_grupo')
                ->select('grupos.codigo_grupo', DB::raw('count(*) as cantidad'))
                ->groupBy('grupos.codigo_grupo')
                ->get()
        ];

        return view('dashboard.autoridad', compact('stats'));
    }
}
