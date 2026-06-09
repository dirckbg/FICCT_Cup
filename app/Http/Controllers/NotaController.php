<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nota;
use App\Models\Postulante;
use App\Models\Materia;
use Illuminate\Support\Facades\Auth;
use App\Models\Docente;
use App\Models\AsignacionAcademica;

class NotaController extends Controller
{
    /**
     * Display a listing of registered grades
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $materiaId = $request->input('materia');

        // Retrieve subjects for filtering
        // If teacher, only load their assigned subjects
        $user = Auth::user();
        if ($user->rol->nombre_rol === 'Docente') {
            $docente = Docente::where('correo', $user->correo)->first();
            $docenteId = $docente ? $docente->id_docente : 0;
            $asignaciones = AsignacionAcademica::where('id_docente', $docenteId)->get();
            $materiaIds = $asignaciones->pluck('id_materia')->unique()->toArray();
            $materias = Materia::whereIn('id_materia', $materiaIds)->get();
        } else {
            $materias = Materia::where('estado', true)->get();
        }

        $notas = Nota::with(['postulante', 'materia'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('postulante', function ($q) use ($search) {
                    $q->where('ci', 'like', "%{$search}%")
                      ->orWhere('nombres', 'like', "%{$search}%")
                      ->orWhere('apellidos', 'like', "%{$search}%");
                });
            })
            ->when($materiaId, function ($query, $materiaId) {
                return $query->where('id_materia', $materiaId);
            })
            ->orderBy('id_nota', 'desc')
            ->paginate(15);

        return view('notas.index', compact('notas', 'materias', 'search', 'materiaId'));
    }

    /**
     * Show form to register grades
     */
    public function create(Request $request)
    {
        $selectedPostulanteId = $request->input('postulante');
        $selectedMateriaId = $request->input('materia');

        // Filter lists depending on role
        $user = Auth::user();
        if ($user->rol->nombre_rol === 'Docente') {
            $docente = Docente::where('correo', $user->correo)->first();
            $docenteId = $docente ? $docente->id_docente : 0;
            
            // Get teacher's groups and materias
            $asignaciones = AsignacionAcademica::where('id_docente', $docenteId)->get();
            $materiaIds = $asignaciones->pluck('id_materia')->unique()->toArray();
            $groupIds = $asignaciones->pluck('id_grupo')->unique()->toArray();
            
            $materias = Materia::whereIn('id_materia', $materiaIds)->get();
            
            // Postulantes assigned to those groups
            $postulantes = Postulante::whereHas('grupos', function($q) use ($groupIds) {
                $q->whereIn('grupos.id_grupo', $groupIds);
            })->get();
        } else {
            $postulantes = Postulante::all();
            $materias = Materia::where('estado', true)->get();
        }

        return view('notas.create', compact('postulantes', 'materias', 'selectedPostulanteId', 'selectedMateriaId'));
    }

    /**
     * Store grade record and output recalculated values from DB triggers
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_postulante' => 'required|exists:postulantes,id_postulante',
            'id_materia' => 'required|exists:materias,id_materia',
            'nota1' => 'nullable|numeric|min:0|max:100',
            'nota2' => 'nullable|numeric|min:0|max:100',
            'nota3' => 'nullable|numeric|min:0|max:100',
        ]);

        $postulanteId = $request->input('id_postulante');
        $materiaId = $request->input('id_materia');

        // Check if grade record already exists
        $existing = Nota::where('id_postulante', $postulanteId)
            ->where('id_materia', $materiaId)
            ->first();

        if ($existing) {
            return redirect('/notas/' . $existing->id_nota . '/edit')
                ->with('error', 'Ya existe un registro de notas para este postulante y materia. Por favor edite las calificaciones aquí.');
        }

        $nota = Nota::create([
            'id_postulante' => $postulanteId,
            'id_materia' => $materiaId,
            'nota1' => $request->input('nota1'),
            'nota2' => $request->input('nota2'),
            'nota3' => $request->input('nota3'),
        ]);

        // Refresh from DB so PostgreSQL triggers populate 'promedio' and 'estado'
        $nota->refresh();

        return redirect('/notas')->with('success', "Calificaciones guardadas. Promedio calculado: {$nota->promedio}. Estado del estudiante: {$nota->estado}");
    }

    /**
     * Show edit form for grade record
     */
    public function edit($id)
    {
        $nota = Nota::with(['postulante', 'materia'])->findOrFail($id);
        return view('notas.edit', compact('nota'));
    }

    /**
     * Update grade record
     */
    public function update(Request $request, $id)
    {
        $nota = Nota::findOrFail($id);

        $request->validate([
            'nota1' => 'nullable|numeric|min:0|max:100',
            'nota2' => 'nullable|numeric|min:0|max:100',
            'nota3' => 'nullable|numeric|min:0|max:100',
        ]);

        $nota->update([
            'nota1' => $request->input('nota1'),
            'nota2' => $request->input('nota2'),
            'nota3' => $request->input('nota3'),
        ]);

        // Fresh retrieve to get Postgres trigger updates
        $nota->refresh();

        return redirect('/notas')->with('success', "Calificaciones actualizadas. Promedio calculado: {$nota->promedio}. Estado del estudiante: {$nota->estado}");
    }
}
