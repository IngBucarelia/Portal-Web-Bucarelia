<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
    
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('area_de_trabajo', 'like', "%{$search}%")
                  ->orWhere('Estado', 'like', "%{$search}%");
            });
        }
    
        $usuarios = $query->orderBy('name')->paginate(5);
    
        return view('admin.usuarios.index', compact('usuarios'));
    }
    


    public function create()
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'area_de_trabajo' => 'nullable|string'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->is_admin ? 1 : 0,
            'area_de_trabajo' => $request->area_de_trabajo,
            'Estado' => 'activo',
            'creado_por' => auth()->user()->id
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$usuario->id,
            'area_de_trabajo' => 'nullable|string'
        ]);

        $usuario->update([
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $request->is_admin ? 1 : 0,
            'area_de_trabajo' => $request->area_de_trabajo
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado.');
    }

    public function toggleEstado($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->Estado = $usuario->Estado === 'activo' ? 'inhabilitado' : 'activo';
        $usuario->save();

        return redirect()->route('usuarios.index')->with('success', 'Estado actualizado.');
    }

    
    public function irinhabilitar()
    {
        return view('admin.usuarios.inhabilitar');
    }

    public function inhabilitar(Request $request)
{
    $request->validate([
        'email2' => 'required|email'
    ]);

    $user = User::where('email', $request->email2)->first();

    if (!$user) {
        return back()->with('error', 'Usuario no encontrado.');
    }

    $user->Estado = $user->Estado === 'activo' ? 'inactivo' : 'activo';
    $user->save();

    return back()->with('success', 'Estado actualizado correctamente.');
}

}
