<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Request;

class RolController extends Controller
{
    private function ensureCanManageRoles(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('roles.manage'), 403);
    }

    public function index()
    {
        $this->ensureCanManageRoles();

        $roles = Rol::with('permisos:id,clave,nombre,modulo,orden')
            ->orderBy('nombre')
            ->get();

        // Agrupar usuarios y conteos vinculados vía rol_id o area_de_trabajo numérico
        $userCounts = [];
        $usersByRole = [];
        foreach (User::select('id', 'name', 'Estado', 'rol_id', 'area_de_trabajo')->orderBy('name')->get() as $u) {
            $effId = $u->rol_id ?: (is_numeric($u->area_de_trabajo) ? (int) $u->area_de_trabajo : null);
            if ($effId) {
                $userCounts[$effId] = ($userCounts[$effId] ?? 0) + 1;
                $usersByRole[$effId][] = [
                    'name' => $u->name,
                    'activo' => (int) $u->Estado === 1,
                ];
            }
        }

        $permisosAgrupados = Permiso::orderBy('orden')->get()->groupBy('modulo');
        $totalPermisos = Permiso::count();

        return view('roles.index', compact('roles', 'userCounts', 'usersByRole', 'permisosAgrupados', 'totalPermisos'));
    }

    public function create()
    {
        $this->ensureCanManageRoles();

        return redirect()->route('roles.index');
    }

    public function store(Request $request)
    {
        $this->ensureCanManageRoles();

        $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre',
            'descripcion' => 'nullable|string|max:500',
        ], [
            'nombre.required' => 'El nombre del rol es obligatorio.',
            'nombre.unique' => 'Ya existe un rol con este nombre.',
        ]);

        $rol = Rol::create([
            'nombre' => trim((string) $request->nombre),
            'descripcion' => $request->filled('descripcion') ? trim((string) $request->descripcion) : null,
            'activo' => 1,
        ]);

        if ($request->boolean('aplicar_base', true)) {
            $baseIds = Permiso::whereIn('clave', [
                'documentos.view',
                'sgc.view',
                'reservas.view',
                'eventos.view',
                'cumpleanos.view',
                'multimedia.view',
            ])->pluck('id')->all();

            if (!empty($baseIds)) {
                $rol->permisos()->sync($baseIds);
            }
        }

        return redirect()->route('roles.index')->with('success', "Rol \"{$rol->nombre}\" creado correctamente.");
    }

    public function edit(Rol $role)
    {
        $this->ensureCanManageRoles();

        return redirect()->route('roles.index');
    }

    public function update(Request $request, Rol $role)
    {
        $this->ensureCanManageRoles();

        $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre,' . $role->id,
            'descripcion' => 'nullable|string|max:500',
        ], [
            'nombre.required' => 'El nombre del rol es obligatorio.',
            'nombre.unique' => 'Ya existe otro rol con este nombre.',
        ]);

        $role->update([
            'nombre' => trim((string) $request->nombre),
            'descripcion' => $request->filled('descripcion') ? trim((string) $request->descripcion) : null,
        ]);

        return redirect()->route('roles.index')->with('success', "Rol \"{$role->nombre}\" actualizado correctamente.");
    }

    public function updatePermisos(Request $request, Rol $role)
    {
        $this->ensureCanManageRoles();

        $request->validate([
            'permisos' => 'nullable|array',
            'permisos.*' => 'integer|exists:permisos,id',
        ]);

        $role->permisos()->sync($request->input('permisos', []));

        return redirect()->route('roles.index')->with('success', "Permisos del rol \"{$role->nombre}\" actualizados correctamente.");
    }

    public function destroy(Rol $role)
    {
        $this->ensureCanManageRoles();

        $tieneUsuarios = User::where('rol_id', $role->id)
            ->orWhere('area_de_trabajo', $role->id)
            ->exists();

        if ($tieneUsuarios) {
            return redirect()->route('roles.index')->with('error', "No puedes eliminar el rol \"{$role->nombre}\" porque tiene usuarios asignados.");
        }

        $nombre = $role->nombre;
        $role->permisos()->detach();
        $role->delete();

        return redirect()->route('roles.index')->with('success', "Rol \"{$nombre}\" eliminado correctamente.");
    }
}
