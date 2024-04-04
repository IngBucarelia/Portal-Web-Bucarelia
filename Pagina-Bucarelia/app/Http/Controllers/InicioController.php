<?php

namespace App\Http\Controllers;

use App\Models\Noticias;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function inicio(){
        return view("home/inicio");
    }

    /*inicio de funciones nosotros */
  public function quienes_somos(){
    return view('Home.nosotros');
  }
  public function historia(){
    return view('Home.historia');
  }

  public function equipo(){
     return view('Home.nuestro_equipo');
  }


  public function p_corporativas(){
    return view('Home.PoliticasCorporativas');
  }
  
  public function VerPdf($nombre)
  {
      $ruta_pdf = public_path('storage/politicas/' . $nombre);
      return response()->file($ruta_pdf);
  }
  

 

  /*sostenibilidad */

  public function ini_ambientales(){
    return view('Home.iniciativas_ambientales');
  }
  public function certificaciones(){
     return view('Home.certificaciones');
  }
  
  public function politicas_ambientales(){
    return view('Home.politica_sosteniblilidad');
    
  }

  public function estructuraorganizacional(){
    return view('Home.estructuraorganizacional');
  }


  /*noticias */

  public function noticias(){
    $noticias = Noticias::all();
    
    return view('Noticias.noticias',compact('noticias'));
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
