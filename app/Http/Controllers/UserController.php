<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\Proceso;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('usuarios.manage'), 403);
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = User::with(['procesos:id,nombre', 'rol.permisos:id', 'permisosDirectos:id']);

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $searchLower = mb_strtolower($search);
            $query->where(function ($q) use ($search, $searchLower) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('rol', function ($rolQ) use ($search) {
                        $rolQ->where('nombre', 'like', "%{$search}%");
                    });

                if ($searchLower === 'activo') {
                    $q->orWhere('Estado', 1);
                } elseif ($searchLower === 'inactivo') {
                    $q->orWhere('Estado', 0);
                }
            });
        }

        $estadoFilter = $request->input('estado');
        if ($estadoFilter === '1' || $estadoFilter === '0') {
            $query->where('Estado', (int) $estadoFilter);
        }

        $rolFilter = $request->input('rol_id');
        if (is_numeric($rolFilter) && (int) $rolFilter > 0) {
            $query->where('rol_id', (int) $rolFilter);
        }

        $usuarios = $query->orderBy('name')->paginate(12)->withQueryString();
        $roles = Rol::with('permisos:id')->orderBy('nombre')->get();
        $procesos = Proceso::orderBy('nombre')->get(['id', 'nombre', 'activo']);
        $permisosAgrupados = Permiso::orderBy('orden')->get()->groupBy('modulo');

        $stats = [
            'total' => User::count(),
            'activos' => User::where('Estado', 1)->count(),
            'inactivos' => User::where('Estado', 0)->count(),
            'admins' => User::where('is_admin', 1)->count(),
        ];

        return view('admin.usuarios.index', compact('usuarios', 'roles', 'procesos', 'permisosAgrupados', 'stats'));
    }

    public function create()
    {
        $this->ensureAdmin();

        $roles = Rol::orderBy('nombre')->get();
        return view('admin.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'rol_id' => 'required|integer|exists:roles,id',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo institucional es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Ya existe un usuario registrado con este correo.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'rol_id.required' => 'Selecciona un rol.',
            'rol_id.exists' => 'El rol seleccionado no es válido.',
        ]);

        $isAdmin = ($request->boolean('is_admin') || $request->boolean('tipo_rol')) ? 1 : 0;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $isAdmin,
            'rol_id' => (int) $request->rol_id,
            'Estado' => 1,
            'creado_por' => (string) auth()->id(),
            'area_de_trabajo' => (int) $request->rol_id,
        ]);

        return redirect()->route('usuarios.index')->with('alerta', 'Usuario creado correctamente.');
    }

    public function edit($id)
    {
        $this->ensureAdmin();

        $usuario = User::findOrFail($id);
        $roles = Rol::orderBy('nombre')->get();
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdmin();

        $usuario = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $usuario->id,
            'rol_id' => 'required|integer|exists:roles,id',
            'password' => 'nullable|string|min:6',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo institucional es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Otro usuario ya utiliza este correo.',
            'rol_id.required' => 'Selecciona un rol.',
            'rol_id.exists' => 'El rol seleccionado no es válido.',
            'password.min' => 'La nueva contraseña debe tener al menos 6 caracteres.',
        ]);

        $isAdmin = ($request->boolean('is_admin') || $request->boolean('tipo_rol')) ? 1 : 0;

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $isAdmin,
            'rol_id' => (int) $request->rol_id,
            'area_de_trabajo' => (int) $request->rol_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->has('estado')) {
            $requestedEstado = $request->boolean('estado') ? 1 : 0;
            if ((int) $usuario->id === (int) auth()->id() && $requestedEstado === 0) {
                return back()->with('error', 'No puedes desactivar tu propio usuario mientras tienes la sesión activa.');
            }
            $data['Estado'] = $requestedEstado;
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('alerta', "Usuario {$usuario->name} actualizado correctamente.");
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        if ((int) $id === (int) auth()->id()) {
            return back()->with('error', 'No puedes desactivar tu propio usuario.');
        }

        $usuario = User::findOrFail($id);
        $usuario->Estado = 0;
        $usuario->save();

        return redirect()->route('usuarios.index')->with('alerta', "El usuario {$usuario->name} fue desactivado.");
    }

    public function toggleEstado($id)
    {
        $this->ensureAdmin();

        $usuario = User::findOrFail($id);

        if ((int) $usuario->id === (int) auth()->id()) {
            return redirect()->back()->with('error', 'No puedes desactivar tu propio usuario mientras tienes la sesión activa.');
        }

        $nuevoEstado = $usuario->Estado ? 0 : 1;
        $usuario->Estado = $nuevoEstado;
        $usuario->save();

        $mensaje = $nuevoEstado
            ? "Usuario {$usuario->name} activado correctamente."
            : "Usuario {$usuario->name} desactivado correctamente.";

        return redirect()->back()->with('alerta', $mensaje);
    }

    public function updatePermisos(Request $request, $id)
    {
        $this->ensureAdmin();

        $usuario = User::findOrFail($id);

        $request->validate([
            'permisos' => 'nullable|array',
            'permisos.*' => 'in:inherit,allow,deny',
        ]);

        $syncData = [];
        foreach ($request->input('permisos', []) as $permisoId => $mode) {
            if (!is_numeric($permisoId) || $mode === 'inherit') {
                continue;
            }
            $syncData[(int) $permisoId] = ['permitido' => $mode === 'allow' ? 1 : 0];
        }

        $usuario->permisosDirectos()->sync($syncData);
        $usuario->clearPermisosCache();

        return redirect()->route('usuarios.index')->with('alerta', "Permisos personalizados de {$usuario->name} actualizados correctamente.");
    }

    public function updateProcesos(Request $request, $id)
    {
        $this->ensureAdmin();

        $usuario = User::findOrFail($id);
        $validated = $request->validate([
            'procesos' => 'nullable|array',
            'procesos.*' => 'required|integer|distinct|exists:procesos,id',
        ]);

        $usuario->procesos()->sync($validated['procesos'] ?? []);

        return redirect()->route('usuarios.index')->with('alerta', "Procesos de {$usuario->name} actualizados correctamente.");
    }

    public function irinhabilitar()
    {
        $this->ensureAdmin();

        return view('admin.usuarios.inhabilitar');
    }

    public function inhabilitar(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'email2' => 'required|email',
        ]);

        $user = User::where('email', $request->email2)->first();

        if (!$user) {
            return back()->with('error', 'Usuario no encontrado.');
        }

        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'No puedes desactivar tu propio usuario mientras tienes la sesión activa.');
        }

        $user->Estado = $user->Estado ? 0 : 1;
        $user->save();

        return back()->with('alerta', 'Estado actualizado correctamente.');
    }
}
