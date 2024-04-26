<?php

namespace App\Http\Controllers;

use App\Models\Documentos;
use App\Models\Noticias;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;


class InicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function inicio(){
  
        $rutaTarjeta = public_path('storage/img/img_bienvenida');
        if (is_dir($rutaTarjeta)) {
          $tarjeta = file::files($rutaTarjeta);

        }else{

          $tarjeta[] =0;
        }

        if(count($tarjeta) > 0){
          $tarjetaunica = $tarjeta[0];
          return view("home/inicio",compact('tarjetaunica'));
        }else{
          $tarjetaunica =0;
          return view("home/inicio",compact('tarjetaunica'));
        }
      
    }

    // logica para popup de bienvenida
    public function registrarBienvenida(){
      return view('Home.admin_popup_bienvenida.registrar');
    }

    public function agregarBienvenida(Request $post){
      $post->validate([
           'tarjeta'=>'required',
      ],[
         'required'=>'Debes insertar una tarjeta',
      ]);
      if($post->hasFile('tarjeta')){

        $tarjeta = $post->file('tarjeta');
        $nombretarjeta = uniqid() . '.' . $tarjeta->getClientOriginalExtension();
        $rutatarjeta = 'img/img_bienvenida/'. $nombretarjeta;
        Storage::put($rutatarjeta, file_get_contents($tarjeta));

       session()->flash('alerta','Se ha guardado la tarjeta con éxito. ');
       return redirect()->back();
      }
    }

    public function eliminar_tarjeta(){
    $rutaCompleta = null;
    $rutaTarjeta = public_path('storage/img/img_bienvenida/');
    if (is_dir($rutaTarjeta)) {

      $tarjeta = file::files($rutaTarjeta);
      if (!empty((array) $tarjeta)) {

        $rutaCompleta = $tarjeta[0];

      }
    }
    if (file_exists($rutaCompleta)) {
      unlink($rutaCompleta);
      session()->flash('alerta', 'Se eliminó con éxito la tarjeta');
      return redirect()->back();
    } else {
      session()->flash('alerta', 'No hay tarjetas para borrar');
      return redirect()->back();
    }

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
    try{
      $doc = Documentos::all();
      return view('Home.PoliticasCorporativas',compact('doc'));
    }catch(\Exception $e){
      session()->flash('alerta','Ha ocurrido un error'.$e->getMessage());
      return redirect()->back();
    }
  }
  
  public function VerPdf($nombre)
  {
      $ruta_pdf = public_path('storage/documentos/'.$nombre);
      return response()->file($ruta_pdf);
  }

  public function registrarDocumento($tipo){

    return view('colaboradores.vista_admin.agregar_doc',compact('tipo'));

  }

  public function agregarDocumento(Request $post){
    $alerta = 0;
    $reglas = [
      
      'area_trabajo1' => 'required_if:doc1,true',
      'area_trabajo2' => 'required_if:doc2,true',
      'area_trabajo3' => 'required_if:doc3,true',
      'area_trabajo4' => 'required_if:doc4,true',
      'area_trabajo5' => 'required_if:doc5,true',
  ];
  
  for ($i = 1; $i <= 5; $i++) {
      if ($post->hasFile('doc'.$i)) {
          $reglas['titulo'.$i] = 'required|max:30'; 
          $reglas['area_trabajo'.$i] = 'required'; 
      }else{
         if($i){
          $alerta++;
         }
      }
  }
  
  $post->validate($reglas, [
    'max' => 'El titulo es muy grande max: 30',
    'area_trabajo1.required' => 'Seleccione el área del documento.',
    'area_trabajo2.required' => 'Seleccione el área del documento.',
    'area_trabajo3.required' => 'Seleccione el área del documento.',
    'area_trabajo4.required' => 'Seleccione el área del documento.',
    'area_trabajo5.required' => 'Seleccione el área del documento.',
    
  ]);
  if($alerta == 5){
    session()->flash('alerta_doc','Debes agregar un documento. ');
    return redirect()->back();
  }
  
    
    try{
     
    for($i = 1; $i<6; $i++){
      if($post->hasFile('doc'.$i)){

          $documento = $post->file('doc'.$i);
          $nombredoc = uniqid() . '.' . $documento->getClientOriginalExtension();
          $rutadoc = 'documentos/'. $nombredoc;
          Storage::put($rutadoc, file_get_contents($documento));
          $doc = new Documentos();
          $doc->titulo = $post->input('titulo'.$i);
          $doc->nombre_doc = $nombredoc;
          $doc->area_del_documento = $post->input('area_trabajo'.$i);

        if($post->hasFile('pantallazo')){
              $imagen = $post->file('pantallazo');
              $nombreImagen = uniqid() . '.' . $imagen->extension();
              $rutaImagen = 'img/img_politicas/'. $nombreImagen;
              Storage::put($rutaImagen, file_get_contents($imagen));
              $doc->pantallazo = $rutaImagen;
            }
            
             $doc->creado_por = Auth::user()->email;
             $doc->save();
     }
      }

      session()->flash('alerta_doc','Se ha guardado con éxito. ');
      return redirect()->back();

      }catch(\Exception $e){
        session()->flash('alerta_doc','Ha ocurrido un error'.$e->getMessage());
        return redirect()->back();

      }

  }

  public function descargar_formato($id){
   try{
        $doc = Documentos::find($id);
        $ruta_doc = public_path('storage/documentos/'.$doc->nombre_doc);
        return response()->download($ruta_doc);

   }catch(\Exception $e){
       session()->flash('alerta','Ha ocurrido un error'.$e->getMessage());
       return redirect()->back();
   }

  }

  public function eliminar_formato($id){
   
    try{
   
        $doc = Documentos::find($id);
        $rutaCompleta = public_path('storage/documentos/'.$doc->nombre_doc);
        $doc->delete();
        unlink($rutaCompleta);
        session()->flash('alerta','Se eliminó el documento con éxito'); 
        return redirect()->back();
        
    }catch(\Exception $e){
        session()->flash('alerta','Ha ocurrido un error '.$e->getMessage());
        return redirect()->back();

    }
      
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
    try{
        $noticias = Noticias::all();
        return view('Noticias.noticias',compact('noticias'));
    }catch(\Exception $e){
      session()->flash('alerta','Ha ocurrido un error'.$e->getMessage());
      return redirect()->back();
    }
  }
  
   
}
