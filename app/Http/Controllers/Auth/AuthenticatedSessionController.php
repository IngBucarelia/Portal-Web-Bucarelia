<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        try{
          
            
            $us = User::where(['email'=>$request->email])->first();
            if($us){
           
                if($us->Estado){
                   
                    $request->authenticate();     
                    $request->session()->regenerate();
                    return redirect()->intended(RouteServiceProvider::HOME());
                }
               
                session()->flash('alerta',' El usuario esta inactivo');
                return redirect()->back()->withInput($request->only('email', 'remember'));
            }else{
               
                $request->authenticate(); 
            }

      
        }catch(QueryException $e){
            session()->flash('alerta555','Ha ocurrido un error: '. $e);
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
