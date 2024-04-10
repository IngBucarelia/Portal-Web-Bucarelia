<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        
        try {
            $us = User::all();
            if($us::count() < 0){
                return view('auth.register');
            }
            
            if (!$user = Auth::user()){

                $rutaTarjeta = public_path('storage/img/img_bienvenida');
                $tarjeta = file::files($rutaTarjeta);
                if(count($tarjeta) > 0){
                $tarjetaunica = $tarjeta[0];
                return view("home/inicio",compact('tarjetaunica'));
                }else{
                $tarjetaunica =0;
                return view("home/inicio",compact('tarjetaunica'));
                }
            }
                
    
            if ($user->isAdmin()) 
                return view('auth.register');
    
            return view('dashboard');
        } catch (\Exception $e) {
            echo $e->getMessage();
            return view('dashboard');
        }
    }
    

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if($request->tipo_rol == 'on')
            $request->tipo_rol = true;


            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class, 'ends_with:bucarelia.com.co'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'area_trabajo'=>'required',
            ], [
                'email.ends_with' => 'El correo electrónico debe terminar con @bucarelia.com.co',
                'area_trabajo.required' => 'Selecciona un área.',
            ]);
            
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->tipo_rol,
            'area_de_trabajo' => $request->area_trabajo,

            
        ]);

        event(new Registered($user));

       // Auth::login($user);

        return redirect(RouteServiceProvider::HOME());
    }
}
