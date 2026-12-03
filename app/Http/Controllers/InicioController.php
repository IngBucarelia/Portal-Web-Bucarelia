<?php

namespace App\Http\Controllers;

use App\Models\Documentos;
use App\Models\Noticias;
use App\Models\Detalle_descarga;
use App\Models\Tarjetas_bienvenida;
use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Models\Carrusel;
use App\Models\Modal;
use App\Models\Producto;
use App\Services\WeatherService;




class InicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function inicio(WeatherService $weatherService)
    {
        // Obtener la última tarjeta de bienvenida de la base de datos
        $tarjetaunica = Tarjetas_bienvenida::latest()->first();
    
        // Si no hay tarjeta en la base de datos, buscar en la carpeta de imágenes
        if (!$tarjetaunica) {
            $rutaTarjeta = public_path('storage/img_bienvenida');
            $tarjetaunica = null;
    
            if (is_dir($rutaTarjeta)) {
                $tarjetas = File::files($rutaTarjeta);
                if (count($tarjetas) > 0) {
                    $tarjetaunica = $tarjetas[0]; // Tomar la primera imagen encontrada
                }
            }
        }
    
        // Obtener la URL si existe una tarjeta única
        $url = ($tarjetaunica && is_object($tarjetaunica)) ? $tarjetaunica->url : null;
    
        // Obtener los registros de la tabla carrusel con la ruta corregida
        $slides = Carrusel::all()->map(function ($item) {
            return [
                'tipo' => $item->tipo,
                'archivo' => asset('storage/carrusel/' . basename($item->archivo)),
                'titulo' => $item->titulo,
                'texto' => $item->texto,
            ];
        });
    
        // Obtener el último registro del modal
        $modal = Modal::latest()->first() ?? null; // Asegurar que si no hay modal, sea null

        $productos = Producto::select('id', 'titulo', 'descripcion', 'imagen1', 'imagen2', 'imagen3')->get();
        $clima = $weatherService->getPlantationWeather();
    
        return view("Home.inicio", compact('tarjetaunica', 'url', 'slides', 'modal', 'productos', 'clima'));
    }
    



    // logica para popup de bienvenida
    public function registrarBienvenida(){
      return view('Home.admin_popup_bienvenida.registrar');
    }

  
    public function agregarBienvenida(Request $post){

      $this->eliminar_tarjeta();
   $post->validate([
       'tarjeta' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'tarjeta_url' => 'required|url',
    ], [
        'tarjeta.required' => 'Debes insertar una tarjeta',
        'tarjeta.image' => 'El archivo debe ser una imagen válida',
        'tarjeta.mimes' => 'Las imágenes permitidas son: jpeg, png, jpg, gif',
        'tarjeta.max' => 'La imagen no debe pesar más de 2MB',
        'tarjeta_url.required' => 'Debes insertar una URL válida',
        'tarjeta_url.url' => 'La URL debe ser válida',
    ]);

   if($post->hasFile('tarjeta')){
     $tarjeta = $post->file('tarjeta');
     $nombretarjeta = 'bienvenida.' . $tarjeta->getClientOriginalExtension();
     $rutatarjeta = 'img/img_bienvenida/'. $nombretarjeta;
     Storage::put($rutatarjeta, file_get_contents($tarjeta));

     $nuevoTarjeta = new Tarjetas_bienvenida();
     $nuevoTarjeta->filename = $nombretarjeta; // Guardar el nombre del archivo
     $nuevoTarjeta->url = $post->tarjeta_url; // Guardar la URL
     $nuevoTarjeta->save(); 

     session()->flash('alerta', 'Se ha guardado la tarjeta con éxito.');
     return redirect()->back();
 }

 // Manejo de error si no se subió la imagen
 session()->flash('alerta', 'No se pudo agregar la tarjeta de bienvenida.');
 return redirect()->back();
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

  public function agregarDocumento(Request $request)
    {
        // 1. Validación general
        $request->validate([
            'documentos' => 'required|array|min:1',
            'documentos.*.titulo' => 'required|string|max:200',
            'documentos.*.archivo' => 'required|file|max:204800',
            'documentos.*.area' => 'required|string',
            'documentos.*.carpeta' => 'nullable|string|max:200',
        ], [
            'documentos.required' => 'Debes agregar al menos un documento.',
        ]);

        try {

            foreach ($request->documentos as $docData) {

                /* ===============================
                * GUARDAR DOCUMENTO
                * =============================== */
                $archivo = $docData['archivo'];
                $nombreDoc = uniqid() . '.' . $archivo->getClientOriginalExtension();
                $rutaDoc = 'documentos/' . $nombreDoc;

                Storage::put($rutaDoc, file_get_contents($archivo));

                $doc = new Documentos();
                $doc->titulo = $docData['titulo'];
                $doc->nombre_doc = $nombreDoc;
                $doc->area_del_documento = $docData['area'];
                $doc->carpeta = $docData['carpeta'] ?? null;
                $doc->creado_por = Auth::user()->email;

                /* ===============================
                * PANTALLAZO SOLO PARA POLÍTICAS
                * =============================== */
                if ($request->hasFile('pantallazo')) {
                    $imagen = $request->file('pantallazo');
                    $nombreImagen = uniqid() . '.' . $imagen->extension();
                    $rutaImagen = 'img/img_politicas/' . $nombreImagen;
                    Storage::put($rutaImagen, file_get_contents($imagen));
                    $doc->pantallazo = $rutaImagen;
                }

                $doc->save();
            }

            return back()->with('alerta_doc', 'Se ha guardado con éxito.');

        } catch (\Exception $e) {
            return back()->with('alerta_doc', 'Error al guardar documentos: '.$e->getMessage());
        }
    }

        public function showDocumentos($id)
        {
            try {

                $doc = Documentos::find($id);
                return response()->json($doc);
            } catch (Exception $e) {
                return response()->json(['success' => false]);
            }
        }

    public function updateDocumentos(Request $request)
    {
        try {
            $doc = Documentos::find($request->id);

            if (!$doc) {
                return response()->json(['success' => false, 'error' => 'Documento no encontrado'], 404);
            }

            $doc->titulo = $request->titulo;

            if ($request->hasFile('nuevo_documento')) {
                $rutaCompleta = public_path('storage/documentos/' . $doc->nombre_doc);

                if (file_exists($rutaCompleta)) {
                    unlink($rutaCompleta);
                }

                $documento = $request->file('nuevo_documento');
                $nombredoc = uniqid() . '.' . $documento->getClientOriginalExtension();
                $rutadoc = 'documentos/' . $nombredoc;
                Storage::put($rutadoc, file_get_contents($documento));
                $doc->nombre_doc = $nombredoc;
            }

            $doc->area_del_documento = $request->area;
            $doc->creado_por = Auth::user()->email;
            $doc->carpeta = $request->carpeta;
            $doc->save();

            return response()->json(['success' => true, 'doc' => $doc]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

 public function descargar_formato($id){
    $fecha_hora = Carbon::now();
   try{

        $doc = Documentos::find($id);
        $usuario = new Detalle_descarga();
        $ruta_doc = public_path('storage/documentos/'.$doc->nombre_doc);
        $usuario->usuario = Auth::user()->email;
        $usuario->fecha_hora =$fecha_hora;
        $usuario->id_documento = $id;
        $usuario->save();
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
        return response()->json(['success'=>true]);

    }catch(\Exception $e){
       return response()->json(['success'=>false]);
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
    // 1. Año actual dinámico
    $añoActual = now()->year;

    // 2. Filtramos, ordenamos y AGRUPAMOS
    $noticias = Noticias::whereYear('created_at', $añoActual)
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function($item) {
            // Esto crea las llaves "2026-04", "2026-03", etc. que el acordeón necesita
            return $item->created_at->format('Y-m');
        });

    // 3. Importante: La vista también pide el "mesActual" para saber qué acordeón abrir
    $mesActual = now()->format('Y-m');

    return view('Noticias.noticias', compact('noticias', 'mesActual'));
}




}
