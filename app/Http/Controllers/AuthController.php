<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'login_role' => 'nullable|in:postulante,administrador',
        ], [
            'login.required' => 'El campo usuario o correo es obligatorio.',
            'password.required' => 'El campo contrasena es obligatorio.',
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        $user = Usuario::where('usuario', $login)
            ->orWhere('correo', $login)
            ->first();

        if (!$user) {
            return back()
                ->withErrors(['login' => 'Las credenciales no coinciden con nuestros registros.'])
                ->withInput();
        }

        if (!$user->estado) {
            return back()
                ->withErrors(['login' => 'Este usuario se encuentra inactivo.'])
                ->withInput();
        }

        $selectedRole = $request->input('login_role');
        $userRole = Str::ascii($user->rol->nombre_rol ?? '');

        if ($selectedRole === 'postulante' && $userRole !== 'Postulante') {
            return back()
                ->withErrors(['login' => 'Selecciona el acceso correcto para este usuario.'])
                ->withInput();
        }

        if ($selectedRole === 'administrador' && $userRole !== 'Administrador') {
            return back()
                ->withErrors(['login' => 'Selecciona el acceso correcto para este usuario.'])
                ->withInput();
        }

        $passwordValid = Hash::check($password, $user->password) || $password === $user->password;

        if (!$passwordValid) {
            return back()
                ->withErrors(['password' => 'La contrasena es incorrecta.'])
                ->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectUser($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showRecoverPassword()
    {
        return view('auth.recuperar');
    }

    public function recoverPassword(Request $request)
    {
        $validated = $request->validate([
            'correo' => 'required|email',
        ]);

        $exists = Usuario::where('correo', $validated['correo'])->exists();

        if (!$exists) {
            return back()
                ->withErrors(['correo' => 'No existe una cuenta registrada con ese correo electronico.'])
                ->withInput();
        }

        return back()->with('success', 'Correo verificado. Contacta a soporte CUP FICCT para completar el restablecimiento.');
    }

    public function showRegister()
    {
        $roles = Rol::where('estado', true)->orderBy('id_rol')->get();

        return view('auth.register', compact('roles'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:160',
            'correo' => 'required|email|max:160|unique:usuarios,correo',
            'id_rol' => 'required|exists:roles,id_rol',
            'password' => 'required|string|min:6|confirmed',
            'terms' => 'accepted',
        ]);

        $baseUser = str($validated['correo'])->before('@')->slug('');
        $username = $baseUser->value() ?: 'usuario';
        $candidate = $username;
        $suffix = 1;

        while (Usuario::where('usuario', $candidate)->exists()) {
            $candidate = $username.$suffix;
            $suffix++;
        }

        Usuario::create([
            'id_rol' => $validated['id_rol'],
            'nombre_completo' => $validated['nombre_completo'],
            'correo' => $validated['correo'],
            'usuario' => $candidate,
            'password' => Hash::make($validated['password']),
            'estado' => true,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Cuenta registrada exitosamente. Ya puedes iniciar sesion.');
    }

    protected function redirectUser($user)
    {
        $roleName = Str::ascii($user->rol->nombre_rol ?? '');

        return match ($roleName) {
            'Administrador' => redirect()->intended('/dashboard/admin'),
            'Asistente Academico' => redirect()->intended('/dashboard/asistente'),
            'Coordinador Academico' => redirect()->intended('/dashboard/coordinador'),
            'Docente' => redirect()->intended('/dashboard/docente'),
            'Postulante' => redirect()->intended('/dashboard/postulante'),
            'Autoridad Academica' => redirect()->intended('/dashboard/autoridad'),
            default => $this->logoutUnauthorizedRole(),
        };
    }

    protected function logoutUnauthorizedRole()
    {
        Auth::logout();

        return redirect('/login')->withErrors(['login' => 'Rol no autorizado en el sistema.']);
    }
}
