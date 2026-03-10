<?php

namespace App\Http\Controllers;              
use Illuminate\Http\Request;
use App\Models\PowerbiUrl;

class PowerbiController extends Controller
{
    public function index()
    {
        $powerbi = PowerbiUrl::orderBy('id', 'desc')->first();
        return view('admin.powerbi', compact('powerbi'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        $powerbi = PowerbiUrl::first();
        if (!$powerbi) {
            $powerbi = new PowerbiUrl();
        }

        $powerbi->url = $request->url;
        $powerbi->save();

        return redirect()->route('admin.powerbi')->with('alerta', 'URL actualizada con éxito.');
    }
    
    public function verPowerBI()
        {
            $powerbi = PowerbiUrl::first(); // Asegúrate que haya una URL válida
            return view('admin.embed', compact('powerbi'));
        }

}
