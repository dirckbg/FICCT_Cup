<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Display a listing of system users
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $usuarios = Usuario::with('rol')
            ->when($search, function ($query, $search) {
                return $query->where('nombre_completo', 'like', "%{$search}%")
                    ->orWhere('usuario', 'like', "%{$search}%")
                    ->orWhere('correo', 'like', "%{$search}%");
            })
            ->orderBy('id_usuario', 'asc')
            ->paginate(15);

        return view('usuarios.index', compact('usuarios', 'search'));
    }

    public function create()
    {
        $roles = Rol::where('estado', true)->orderBy('id_rol')->get();

        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:160',
            'ci' => 'nullable|string|max:30',
            'correo' => 'required|email|max:160|unique:usuarios,correo',
            'telefono' => 'nullable|string|max:40',
            'genero' => 'nullable|string|max:20',
            'id_rol' => 'required|exists:roles,id_rol',
            'usuario' => 'required|string|max:80|unique:usuarios,usuario',
            'password' => 'required|string|min:6',
        ]);

        Usuario::create([
            'id_rol' => $validated['id_rol'],
            'nombre_completo' => $validated['nombre_completo'],
            'correo' => $validated['correo'],
            'usuario' => $validated['usuario'],
            'ci' => $validated['ci'] ?? null,
            'telefono' => $validated['telefono'] ?? null,
            'genero' => $validated['genero'] ?? null,
            'password' => Hash::make($validated['password']),
            'estado' => true,
        ]);

        return redirect()
            ->route('usuarios.create')
            ->with('success', 'Perfil registrado exitosamente.');
    }

    /**
     * Display the specified user profile details
     */
    public function show($id)
    {
        $usuario = Usuario::with('rol')->findOrFail($id);
        $roles = Rol::where('estado', true)->get();
        return view('usuarios.show', compact('usuario', 'roles'));
    }

    /**
     * Toggle the active/inactive state of a user
     */
    public function toggleState($id)
    {
        $usuario = Usuario::findOrFail($id);
        
        // Prevent disabling yourself
        if (auth()->id() == $usuario->id_usuario) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta de usuario.');
        }

        $usuario->estado = !$usuario->estado;
        $usuario->save();

        $statusMsg = $usuario->estado ? 'activado' : 'desactivado';
        return back()->with('success', "El usuario ha sido {$statusMsg} con éxito.");
    }

    /**
     * Assign a new role to the user
     */
    public function assignRole(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'id_rol' => 'required|exists:roles,id_rol'
        ]);

        // Prevent changing your own admin role to avoid lockout
        if (auth()->id() == $usuario->id_usuario && $usuario->id_rol != $request->input('id_rol')) {
            return back()->with('error', 'No puedes cambiar tu propio rol de acceso.');
        }

        $usuario->id_rol = $request->input('id_rol');
        $usuario->save();

        return back()->with('success', 'Rol de acceso actualizado con éxito.');
    }
}
