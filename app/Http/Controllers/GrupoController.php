<?php

namespace App\Http\Controllers;

use App\Models\AsignacionAcademica;
use App\Models\Aula;
use App\Models\Docente;
use App\Models\Grupo;
use App\Models\Horario;
use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GrupoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $turno = in_array($request->input('turno'), ['manana', 'tarde', 'noche'], true)
            ? $request->input('turno')
            : 'todos';

        $grupos = Grupo::query()
            ->withCount('postulantes')
            ->with([
                'asignaciones' => fn ($query) => $query
                    ->where('estado', true)
                    ->with(['docente', 'materia', 'aula', 'horario'])
                    ->orderBy('id_asignacion'),
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('codigo_grupo', 'ilike', "%{$search}%")
                        ->orWhere('gestion', 'ilike', "%{$search}%")
                        ->orWhereHas('asignaciones.docente', fn ($query) => $query->where('nombre_completo', 'ilike', "%{$search}%"))
                        ->orWhereHas('asignaciones.materia', fn ($query) => $query->where('nombre_materia', 'ilike', "%{$search}%"))
                        ->orWhereHas('asignaciones.aula', fn ($query) => $query->where('nombre_aula', 'ilike', "%{$search}%"));
                });
            })
            ->when($turno !== 'todos', function ($query) use ($turno) {
                [$inicio, $fin] = match ($turno) {
                    'manana' => ['00:00:00', '11:59:59'],
                    'tarde' => ['12:00:00', '17:59:59'],
                    'noche' => ['18:00:00', '23:59:59'],
                };

                $query->whereHas('asignaciones.horario', fn ($query) => $query->whereBetween('hora_inicio', [$inicio, $fin]));
            })
            ->orderByDesc('id_grupo')
            ->paginate(8)
            ->withQueryString();

        $totalGrupos = Grupo::count();
        $stats = [
            'total' => $totalGrupos,
            'creados_mes' => Grupo::whereYear('fecha_creacion', now()->year)->whereMonth('fecha_creacion', now()->month)->count(),
            'sin_docente' => Grupo::whereDoesntHave('asignaciones', fn ($query) => $query->where('estado', true))->count(),
            'promedio_estudiantes' => $totalGrupos > 0
                ? (int) round(DB::table('postulante_grupo')->count() / $totalGrupos)
                : 0,
            'aulas_ocupadas' => AsignacionAcademica::where('estado', true)->whereNotNull('id_aula')->distinct()->count('id_aula'),
            'total_aulas' => Aula::where('estado', true)->count(),
        ];

        return view('grupos.index', [
            'grupos' => $grupos,
            'stats' => $stats,
            'search' => $search,
            'turno' => $turno,
            'docentes' => Docente::where('estado', true)->orderBy('nombre_completo')->get(),
            'materias' => Materia::where('estado', true)->orderBy('nombre_materia')->get(),
            'aulas' => Aula::where('estado', true)->orderBy('nombre_aula')->get(),
            'horarios' => Horario::orderBy('dia')->orderBy('hora_inicio')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateGroup($request);

        DB::transaction(function () use ($validated) {
            $grupo = Grupo::create([
                'codigo_grupo' => $validated['codigo_grupo'],
                'gestion' => $validated['gestion'],
                'capacidad_maxima' => $validated['capacidad_maxima'],
                'cantidad_estudiantes' => 0,
                'estado' => $validated['estado'],
                'fecha_creacion' => now(),
            ]);

            $this->saveAssignment($grupo, $validated);
        });

        return redirect()->route('grupos.index')->with('success', 'Grupo creado correctamente.');
    }

    public function update(Request $request, Grupo $grupo)
    {
        $validated = $this->validateGroup($request, $grupo);

        DB::transaction(function () use ($grupo, $validated) {
            $grupo->update([
                'codigo_grupo' => $validated['codigo_grupo'],
                'gestion' => $validated['gestion'],
                'capacidad_maxima' => $validated['capacidad_maxima'],
                'estado' => $validated['estado'],
            ]);

            $this->saveAssignment($grupo, $validated);
        });

        return redirect()->route('grupos.index')->with('success', 'Grupo actualizado correctamente.');
    }

    public function destroy(Grupo $grupo)
    {
        DB::transaction(function () use ($grupo) {
            $grupo->asignaciones()->delete();
            DB::table('postulante_grupo')->where('id_grupo', $grupo->id_grupo)->delete();
            $grupo->delete();
        });

        return redirect()->route('grupos.index')->with('success', 'Grupo eliminado correctamente.');
    }

    private function validateGroup(Request $request, ?Grupo $grupo = null): array
    {
        return $request->validate([
            'codigo_grupo' => [
                'required',
                'string',
                'max:40',
                Rule::unique('grupos', 'codigo_grupo')->ignore($grupo?->id_grupo, 'id_grupo'),
            ],
            'gestion' => ['required', 'string', 'max:20'],
            'capacidad_maxima' => ['required', 'integer', 'min:1', 'max:500'],
            'estado' => ['required', Rule::in(['ACTIVO', 'INACTIVO'])],
            'id_docente' => ['nullable', 'required_with:id_materia', 'exists:docentes,id_docente'],
            'id_materia' => ['nullable', 'required_with:id_docente', 'exists:materias,id_materia'],
            'id_aula' => ['nullable', 'exists:aulas,id_aula'],
            'id_horario' => ['nullable', 'exists:horarios,id_horario'],
        ]);
    }

    private function saveAssignment(Grupo $grupo, array $validated): void
    {
        $assignment = $grupo->asignaciones()->orderBy('id_asignacion')->first();

        if (empty($validated['id_docente']) || empty($validated['id_materia'])) {
            if ($assignment) {
                $assignment->delete();
            }

            return;
        }

        $values = [
            'id_docente' => $validated['id_docente'],
            'id_materia' => $validated['id_materia'],
            'id_aula' => $validated['id_aula'] ?? null,
            'id_horario' => $validated['id_horario'] ?? null,
            'estado' => true,
        ];

        $assignment
            ? $assignment->update($values)
            : $grupo->asignaciones()->create($values);
    }
}
