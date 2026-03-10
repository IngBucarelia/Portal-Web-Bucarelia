<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function index()
    {
        $roles = Rol::all();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nombre'=>'required|unique:roles']);
        Rol::create($request->all());
        return redirect()->route('roles.index');
    }

    public function edit(Rol $role)
    {
        return view('roles.create', compact('role'));
    }

    public function update(Request $request, Rol $role)
    {
        $request->validate(['nombre'=>'required']);
        $role->update($request->all());
        return redirect()->route('roles.index');
    }

    public function destroy(Rol $role)
    {
        $role->delete();
        return back();
    }
}