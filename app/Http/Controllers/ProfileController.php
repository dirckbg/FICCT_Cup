<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile.show', [
            'user' => $request->user()->load('rol'),
        ]);
    }

    public function updateInformation(Request $request)
    {
        $user = $request->user()->load('rol');

        abort_unless(($user->rol->nombre_rol ?? null) === 'Administrador', 403);

        $validated = $request->validate([
            'nombre_completo' => ['required', 'string', 'max:160'],
            'correo' => [
                'required',
                'email',
                'max:160',
                Rule::unique('usuarios', 'correo')->ignore($user->id_usuario, 'id_usuario'),
            ],
            'ci' => ['nullable', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:40'],
            'genero' => ['nullable', 'string', Rule::in(['Masculino', 'Femenino', 'Otro'])],
        ]);

        $user->update($validated);

        return back()->with('success', 'Informacion del perfil actualizada.');
    }

    public function updatePhoto(Request $request)
    {
        $validated = $request->validate([
            'foto_perfil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $user = $request->user();
        $path = $validated['foto_perfil']->store('profile-photos', 'public');

        if ($user->foto_perfil) {
            Storage::disk('public')->delete($user->foto_perfil);
        }

        $user->update(['foto_perfil' => $path]);

        return back()->with('success', 'Foto de perfil actualizada.');
    }
}
