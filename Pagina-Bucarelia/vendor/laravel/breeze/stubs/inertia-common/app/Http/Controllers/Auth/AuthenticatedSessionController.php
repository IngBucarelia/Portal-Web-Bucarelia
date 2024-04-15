<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        try{
            return Inertia::render('Auth/Login', [
                'canResetPassword' => Route::has('password.request'),
                'status' => session('status'),
            ]);
        }catch(Exception $e){
            session()->flash('alerta','Ha ocurrido un error '.$e->getMessage());
            return redirect()->back();
 
            
        }
       
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        try{
            $us = User::where(['email'=>$request->email])->first();
            if($us->Estado){
                $request->authenticate();     
                $request->session()->regenerate();
                return redirect()->intended(RouteServiceProvider::HOME());
            }
            session()->flash('alerta',' El usuario esta inactivo');
            return redirect()->back();
        } catch (QueryException $e){

            session()->flash('alerta','Ha ocurrido un error inesperado intenta de nuevo '.$e->getMessage());
           return redirect()->back();


        }catch(Exception $e){
          session()->flash('alerta','Ha ocurrido un error inesperado intenta de nuevo');
           return redirect()->back();

        }
        
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
