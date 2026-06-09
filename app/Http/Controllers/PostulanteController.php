<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postulante;
use App\Models\Carrera;
use App\Models\Inscripcion;
use App\Models\Requisito;
use Illuminate\Support\Facades\DB;

class PostulanteController extends Controller
{
    /**
     * Display a listing of applicants
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status', 'todos');
        $sort = $request->input('sort', 'fecha');

        $query = Postulante::with([
            'carrera1',
            'carrera2',
            'inscripciones' => fn ($query) => $query->orderByDesc('id_inscripcion'),
            'requisitos',
        ])
            ->when($search, function ($query, $search) {
                return $query->where(function ($query) use ($search) {
                    $query->where('ci', 'ilike', "%{$search}%")
                    ->orWhere('numero_registro', 'ilike', "%{$search}%")
                    ->orWhere('nombres', 'ilike', "%{$search}%")
                    ->orWhere('apellidos', 'ilike', "%{$search}%")
                    ->orWhere('correo', 'ilike', "%{$search}%");
                });
            })
            ->when($status === 'pendientes', fn ($query) => $query->whereHas(
                'inscripciones',
                fn ($query) => $query->where('estado_pago', '!=', 'PAGADO')
            ))
            ->when($status === 'aprobados', fn ($query) => $query->where('estado_postulante', 'APROBADO'))
            ->when($status === 'rechazados', fn ($query) => $query->where('estado_postulante', 'REPROBADO'));

        match ($sort) {
            'nombre' => $query->orderBy('nombres')->orderBy('apellidos'),
            'pago' => $query->orderByRaw(
                "(select estado_pago from inscripciones where inscripciones.id_postulante = postulantes.id_postulante order by id_inscripcion desc limit 1) asc"
            ),
            default => $query->orderByDesc('fecha_registro')->orderByDesc('id_postulante'),
        };

        $postulantes = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => Postulante::count(),
            'pendientes' => Postulante::whereHas('inscripciones', fn ($query) => $query->where('estado_pago', '!=', 'PAGADO'))->count(),
            'inscritos' => Postulante::whereHas('inscripciones', fn ($query) => $query->whereIn('estado_inscripcion', ['INSCRITO', 'REGISTRADA']))->count(),
            'pagados' => Postulante::whereHas('inscripciones', fn ($query) => $query->where('estado_pago', 'PAGADO'))->count(),
        ];

        return view('postulantes.index', compact('postulantes', 'search', 'status', 'sort', 'stats'));
    }

    public function export(Request $request)
    {
        $postulantes = Postulante::with(['carrera1', 'inscripciones'])
            ->orderByDesc('id_postulante')
            ->get();

        return response()->streamDownload(function () use ($postulantes) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Registro', 'CI', 'Nombre completo', 'Correo', 'Carrera', 'Estado de pago', 'Estado']);

            foreach ($postulantes as $postulante) {
                $inscripcion = $postulante->inscripciones->sortByDesc('id_inscripcion')->first();
                fputcsv($output, [
                    $postulante->numero_registro ?: $postulante->id_postulante,
                    $postulante->ci,
                    trim($postulante->nombres.' '.$postulante->apellidos),
                    $postulante->correo,
                    $postulante->carrera1->nombre_carrera ?? '',
                    $inscripcion->estado_pago ?? 'PAGO PENDIENTE',
                    $postulante->estado_postulante,
                ]);
            }

            fclose($output);
        }, 'postulantes-cup-'.date('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Show the form for creating a new applicant
     */
    public function create()
    {
        $carreras = Carrera::where('estado', true)->get();
        return view('postulantes.create', compact('carreras'));
    }

    public function publicCreate()
    {
        $carreras = Carrera::where('estado', true)->orderBy('nombre_carrera')->get();

        return view('postulantes.registro-pago', compact('carreras'));
    }

    public function publicStore(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:240',
            'ci' => 'required|string|max:30|unique:postulantes,ci',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string|max:20',
            'correo' => 'required|email|max:160|unique:postulantes,correo|unique:usuarios,correo',
            'telefono' => 'required|string|max:40',
            'direccion' => 'required|string|max:220',
            'colegio_procedencia' => 'required|string|max:180',
            'anio_egreso' => 'required|integer|min:1950|max:'.date('Y'),
            'id_carrera_primera_opcion' => 'required|exists:carreras,id_carrera',
            'id_carrera_segunda_opcion' => 'nullable|exists:carreras,id_carrera',
            'doc_ci' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096',
            'doc_bachiller' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:8192',
        ]);

        [$nombres, $apellidos] = $this->splitFullName($validated['nombre_completo']);

        $inscripcionId = DB::transaction(function () use ($validated, $nombres, $apellidos) {
            $postulante = Postulante::create([
                'ci' => $validated['ci'],
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'sexo' => $validated['sexo'],
                'direccion' => $validated['direccion'],
                'telefono' => $validated['telefono'],
                'correo' => $validated['correo'],
                'colegio_procedencia' => $validated['colegio_procedencia'].' - Egreso '.$validated['anio_egreso'],
                'ciudad' => 'Santa Cruz',
                'id_carrera_primera_opcion' => $validated['id_carrera_primera_opcion'],
                'id_carrera_segunda_opcion' => $validated['id_carrera_segunda_opcion'] ?? null,
                'estado_postulante' => 'REGISTRADO',
            ]);

            $requisitos = Requisito::where('estado', true)->get();
            foreach ($requisitos as $req) {
                DB::table('postulante_requisitos')->insert([
                    'id_postulante' => $postulante->id_postulante,
                    'id_requisito' => $req->id_requisito,
                    'entregado' => false,
                    'fecha_entrega' => null,
                    'observacion' => 'Pendiente de validacion',
                ]);
            }

            return DB::table('inscripciones')->insertGetId([
                'id_postulante' => $postulante->id_postulante,
                'gestion' => date('Y'),
                'estado_pago' => 'PAGO PENDIENTE',
                'comprobante_pago' => null,
                'estado_inscripcion' => 'EN PROCESO',
                'fecha_inscripcion' => now(),
            ], 'id_inscripcion');
        });

        return redirect()->route('postulantes.public.payment', $inscripcionId);
    }

    public function showPaymentConfirmation($id)
    {
        $inscripcion = Inscripcion::with(['postulante.carrera1'])->findOrFail($id);

        return view('postulantes.confirmacion-pago', compact('inscripcion'));
    }

    /**
     * Store a newly created applicant
     */
    public function store(Request $request)
    {
        $request->validate([
            'ci' => 'required|string|unique:postulantes,ci',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string|in:M,F',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100|unique:postulantes,correo',
            'colegio_procedencia' => 'nullable|string|max:150',
            'ciudad' => 'nullable|string|max:100',
            'id_carrera_primera_opcion' => 'required|exists:carreras,id_carrera',
            'id_carrera_segunda_opcion' => 'nullable|exists:carreras,id_carrera',
            'estado_postulante' => 'required|string',
        ]);

        DB::transaction(function() use ($request) {
            $postulante = Postulante::create($request->all());

            // Initialize requirements checklist for the new applicant
            $requisitos = Requisito::where('estado', true)->get();
            foreach ($requisitos as $req) {
                DB::table('postulante_requisitos')->insert([
                    'id_postulante' => $postulante->id_postulante,
                    'id_requisito' => $req->id_requisito,
                    'entregado' => false,
                    'fecha_entrega' => null,
                    'observacion' => 'Pendiente de entrega'
                ]);
            }

            // Create initial enrollment shell
            DB::table('inscripciones')->insert([
                'id_postulante' => $postulante->id_postulante,
                'gestion' => date('Y'),
                'estado_pago' => 'PAGO PENDIENTE',
                'estado_inscripcion' => 'EN PROCESO',
                'fecha_inscripcion' => now()
            ]);
        });

        return redirect('/postulantes')->with('success', 'Postulante registrado con éxito.');
    }

    /**
     * Display the specified applicant
     */
    public function show($id)
    {
        $postulante = Postulante::with(['carrera1', 'carrera2'])->findOrFail($id);
        
        $inscripcion = $postulante->inscripciones()->first();
        
        $requisitos = DB::table('postulante_requisitos')
            ->join('requisitos', 'postulante_requisitos.id_requisito', '=', 'requisitos.id_requisito')
            ->where('postulante_requisitos.id_postulante', $postulante->id_postulante)
            ->select('postulante_requisitos.id_postulante_requisito', 'requisitos.nombre_requisito', 'requisitos.obligatorio', 'postulante_requisitos.entregado', 'postulante_requisitos.fecha_entrega', 'postulante_requisitos.observacion')
            ->get();

        $grupo = $postulante->grupos()->first();
        $notas = $postulante->notas()->with('materia')->get();

        return view('postulantes.show', compact('postulante', 'inscripcion', 'requisitos', 'grupo', 'notas'));
    }

    /**
     * Show the form for editing the specified applicant
     */
    public function edit($id)
    {
        $postulante = Postulante::findOrFail($id);
        $carreras = Carrera::where('estado', true)->get();
        return view('postulantes.edit', compact('postulante', 'carreras'));
    }

    /**
     * Update the specified applicant in storage
     */
    public function update(Request $request, $id)
    {
        $postulante = Postulante::findOrFail($id);

        $request->validate([
            'ci' => 'required|string|unique:postulantes,ci,' . $postulante->id_postulante . ',id_postulante',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'sexo' => 'required|string|in:M,F',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100|unique:postulantes,correo,' . $postulante->id_postulante . ',id_postulante',
            'colegio_procedencia' => 'nullable|string|max:150',
            'ciudad' => 'nullable|string|max:100',
            'id_carrera_primera_opcion' => 'required|exists:carreras,id_carrera',
            'id_carrera_segunda_opcion' => 'nullable|exists:carreras,id_carrera',
            'estado_postulante' => 'required|string',
        ]);

        $postulante->update($request->all());

        return redirect('/postulantes/' . $id)->with('success', 'Datos del postulante actualizados con éxito.');
    }

    /**
     * Remove the specified applicant from storage
     */
    public function destroy($id)
    {
        $postulante = Postulante::findOrFail($id);
        
        DB::transaction(function() use ($postulante) {
            // Remove linked checklist records
            DB::table('postulante_requisitos')->where('id_postulante', $postulante->id_postulante)->delete();
            // Remove linked group assign records
            DB::table('postulante_grupo')->where('id_postulante', $postulante->id_postulante)->delete();
            // Remove linked grade records
            DB::table('notas')->where('id_postulante', $postulante->id_postulante)->delete();
            // Remove linked enrollment records
            DB::table('inscripciones')->where('id_postulante', $postulante->id_postulante)->delete();
            
            $postulante->delete();
        });

        return redirect('/postulantes')->with('success', 'Postulante eliminado con éxito.');
    }

    /**
     * Update requirement checklist via post request
     */
    public function updateRequirement(Request $request, $id)
    {
        $request->validate([
            'id_requisito_pivot' => 'required|integer',
            'entregado' => 'required|boolean',
            'observacion' => 'nullable|string'
        ]);

        DB::table('postulante_requisitos')
            ->where('id_postulante_requisito', $request->input('id_requisito_pivot'))
            ->update([
                'entregado' => $request->input('entregado'),
                'fecha_entrega' => $request->input('entregado') ? now() : null,
                'observacion' => $request->input('observacion') ?? ''
            ]);

        return back()->with('success', 'Estado de requisito actualizado.');
    }

    private function splitFullName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName));

        if (count($parts) <= 1) {
            return [$fullName, ''];
        }

        $midpoint = (int) ceil(count($parts) / 2);

        return [
            implode(' ', array_slice($parts, 0, $midpoint)),
            implode(' ', array_slice($parts, $midpoint)),
        ];
    }

}
