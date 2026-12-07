<?php

namespace App\Http\Controllers;              
use Illuminate\Http\Request;
use App\Models\PowerbiUrl;

class PowerbiController extends Controller
{
    public function index()
    {
        abort_unless((bool) auth()->user()?->tienePermiso('documentos.manage'), 403);
        $powerbi = PowerbiUrl::orderBy('id', 'desc')->first();
        return view('admin.powerbi', compact('powerbi'));
    }

    public function update(Request $request)
    {
        abort_unless((bool) auth()->user()?->tienePermiso('documentos.manage'), 403);

        $request->validate([
            'url' => 'required|url'
        ]);

        $powerbi = PowerbiUrl::first();
        if (!$powerbi) {
            $powerbi = new PowerbiUrl();
        }

        $powerbi->url = $request->url;
        $powerbi->save();

        return redirect()->route('admin.powerbi')->with('success', 'URL actualizada con éxito.');
    }
    
    public function verPowerBI()
        {
            abort_unless((bool) auth()->user()?->tienePermiso('powerbi.view'), 403);
            $powerbi = PowerbiUrl::first(); // Asegúrate que haya una URL válida
            return view('admin.embed', compact('powerbi'));
        }

}
