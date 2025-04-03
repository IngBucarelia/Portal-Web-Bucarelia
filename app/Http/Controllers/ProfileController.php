<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{


    public function users(Request $request)
    {
        $users = User::all();
        return view('profile.users', ['users' => $users]);
    }
    

    public function updateUser(Request $request, $id) {
        // Validar los campos
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'area_trabajo' => 'required|string',
        ]);
    
        // Buscar al usuario que será actualizado
        $usuario = User::findOrFail($id);
    
        // Actualizar los datos del usuario
        $usuario->update($validatedData);
    
        // Redirigir con mensaje de éxito
        return redirect()->route('profile.users')->with('success', 'Usuario actualizado correctamente.');
    }
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
    public function inhabilitar_user(Request $request){
        
        $request->validate([
            'email2' => ['required'],
        ]);
      $us = User::where('email',$request->email2)->first();
      if($us->Estado){
          $us->Estado = 0;
          $us->save();
          session()->flash('alerta','Se inhabilitó el usuario con éxito');

      }else{
        $us->Estado = 1;
          $us->save();
        session()->flash('alerta','El usuario se encuentra habilitado');
      }
      return redirect()->back();
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
