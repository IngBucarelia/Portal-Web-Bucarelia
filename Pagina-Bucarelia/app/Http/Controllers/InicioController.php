<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function inicio(){
        return view("home/inicio");
    }

  public function nosotros(){
    return view('Home.nosotros');
  }
  public function historia(){
    return view('Home.historia');
  }

  public function estructuraorganizacional(){
    return view('Home.estructuraorganizacional');
  }
  
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
