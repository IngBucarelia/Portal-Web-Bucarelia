<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Rol;

class AsignacionRolController extends Controller
{
    public function index()
    {
        return view('seguridad.asignacion_roles', [
            'usuarios' => User::orderBy('name')->get(),
            'roles'    => Rol::orderBy('nombre')->get(), // 👈 SIN activo
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'rol_id'  => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->rol_id = $request->rol_id;
        $user->save();

        return back()->with('success', 'Rol asignado correctamente');
    }
}