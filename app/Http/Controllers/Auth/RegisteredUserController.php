<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use App\Models\Role; // <--- ASEGÚRATE DE IMPORTAR TU MODELO DE ROLES

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        try {
            // Lógica de la tarjeta de bienvenida
            $rutaTarjeta = public_path('storage/img/img_bienvenida');
            $tarjeta = File::exists($rutaTarjeta) ? File::files($rutaTarjeta) : [];
            $tarjetaunica = (count($tarjeta) > 0) ? $tarjeta[0] : 0;

            // 1. RECUPERAR LOS ROLES PARA LA VISTA
            $roles = Rol::all(); 

            if (!Auth::user()) {
                $us = User::all();
                if ($us->count() < 1) {
                    // 2. PASAR LOS ROLES AQUÍ
                    return view('auth.register', compact('roles'));
                }
                return view("home.inicio", compact('tarjetaunica'));
            }

            if (Auth::user()->is_admin) {
                // 2. Y PASAR LOS ROLES AQUÍ TAMBIÉN
                return view('auth.register', compact('roles'));
            }

            return view("home.inicio", compact('tarjetaunica'));

        } catch (\Exception $e) {
            // En caso de error, también pasamos roles o manejamos el fallo
            $roles = Rol::all(); 
            return view("home.inicio", compact('tarjetaunica', 'roles'));
        }
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
       
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class, 'ends_with:bucarelia.com.co'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'area_de_trabajo'=>'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->tipo_rol == 'on' ? true : false,
            'area_de_trabajo' => $request->area_de_trabajo, // Aquí llegará el value que definiste en el select
            'creado_por' => Auth::user() ? Auth::user()->email : $request->email,
        ]);

        event(new Registered($user));
        return redirect(RouteServiceProvider::HOME());
    }
}
