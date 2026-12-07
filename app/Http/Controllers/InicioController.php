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
use Illuminate\Validation\Rule;
use App\Models\Carrusel;
use App\Models\Modal;
use App\Models\Producto;
use App\Services\WeatherService;




class InicioController extends Controller
{
    private function canManageDocumentAction(string $permission): bool
    {
        $user = Auth::user();

        return $user !== null && (
            $user->tienePermiso('documentos.manage')
            || $user->tienePermiso($permission)
        );
    }

    private function assignedDocumentAreas(): array
    {
        return Auth::user()
            ->procesos()
            ->where('procesos.activo', true)
            ->orderBy('procesos.nombre')
            ->pluck('procesos.nombre')
            ->all();
    }

    private function allowedDocumentAreas(): array
    {
        $areas = $this->assignedDocumentAreas();
        if ($this->canManageDocumentAction('documentos.all_areas')) {
            $areas[] = 'todas';
        }

        return array_values(array_unique($areas));
    }

    private function isAllDocumentAreas(?string $area): bool
    {
        return in_array(mb_strtolower(trim((string) $area)), ['todas', 'todas las áreas', 'todas las areas'], true);
    }

    private function ensureDocumentIsInAssignedArea(Documentos $documento): void
    {
        abort_unless(
            $this->isAllDocumentAreas($documento->area_del_documento)
            || in_array($documento->area_del_documento, $this->assignedDocumentAreas(), true),
            403
        );
    }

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
      abort_unless(Auth::check(), 403);
      $documento = Documentos::where('nombre_doc', $nombre)->first();
      if ($documento) {
          $this->ensureDocumentIsInAssignedArea($documento);
      } else {
          abort_unless(\App\Models\Circular::where('nombre_doc', $nombre)->exists(), 404);
      }

      $ruta_pdf = public_path('storage/documentos/'.$nombre);
      abort_unless(is_file($ruta_pdf), 404);
      return response()->file($ruta_pdf);
  }

  public function registrarDocumento($tipo){

    $modal = in_array($tipo, ['politica', 'politicas'], true) ? 'politica' : 'documento';
    $permission = $modal === 'politica'
        ? 'documentos.politica.create'
        : 'documentos.documento.create';
    abort_unless($this->canManageDocumentAction($permission), 403);

    return redirect()->route('consultaDoc', ['modal' => $modal]);

  }

  public function agregarDocumento(Request $request)
    {
        $tipo = $request->validate([
            'tipo' => 'required|in:documento,politica',
        ])['tipo'];
        $permission = $tipo === 'politica'
            ? 'documentos.politica.create'
            : 'documentos.documento.create';
        abort_unless($this->canManageDocumentAction($permission), 403);

        $areas = $this->allowedDocumentAreas();
        $request->validate([
            'documentos' => 'required|array|min:1',
            'documentos.*.titulo' => 'required|string|max:200',
            'documentos.*.archivo' => 'required|file|mimes:pdf|max:20480',
            'documentos.*.area' => ['required', 'string', Rule::in($areas)],
            'documentos.*.carpeta' => 'nullable|string|max:200',
            'documentos.*.pantallazo' => $tipo === 'politica'
                ? 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
                : 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'documentos.required' => 'Debes agregar al menos un documento.',
            'documentos.*.archivo.required' => 'Debes seleccionar un archivo PDF.',
            'documentos.*.archivo.mimes' => 'El documento debe estar en formato PDF.',
            'documentos.*.archivo.max' => 'El archivo PDF no debe superar los 20 MB.',
            'documentos.*.pantallazo.required' => 'Debes adjuntar la imagen de la política.',
            'documentos.*.pantallazo.image' => 'El pantallazo debe ser una imagen.',
            'documentos.*.pantallazo.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'documentos.*.pantallazo.max' => 'La imagen no debe superar los 5 MB.',
        ]);

        foreach ($request->input('documentos') as $index => $docData) {
            $archivo = $request->file("documentos.{$index}.archivo");
            $nombreDoc = bin2hex(random_bytes(16)) . '.pdf';
            $rutaDoc = Storage::disk('local')->putFileAs('documentos', $archivo, $nombreDoc);

            if ($rutaDoc === false) {
                throw new \RuntimeException('No fue posible guardar el archivo del documento.');
            }

            $doc = new Documentos();
            $doc->titulo = trim($docData['titulo']);
            $doc->nombre_doc = $nombreDoc;
            $doc->area_del_documento = $docData['area'];
            $doc->carpeta = $tipo === 'politica'
                ? 'Políticas'
                : (trim((string) ($docData['carpeta'] ?? '')) ?: 'Documentos');
            $doc->creado_por = Auth::user()->email;

            $pantallazo = $request->file("documentos.{$index}.pantallazo");
            if ($pantallazo) {
                $nombreImagen = bin2hex(random_bytes(16)) . '.' . $pantallazo->extension();
                $rutaImagen = Storage::disk('local')->putFileAs('img/img_politicas', $pantallazo, $nombreImagen);
                if ($rutaImagen === false) {
                    Storage::disk('local')->delete('documentos/' . $nombreDoc);
                    throw new \RuntimeException('No fue posible guardar la imagen de la política.');
                }
                $doc->pantallazo = $rutaImagen;
            }

            $doc->save();
        }

        return redirect()->route('consultaDoc')->with(
            'success',
            $tipo === 'politica' ? 'Política agregada correctamente.' : 'Documento agregado correctamente.'
        );
    }

        public function showDocumentos($id)
        {
                abort_unless($this->canManageDocumentAction('documentos.update'), 403);
            try {

                    $doc = Documentos::findOrFail($id);
                    $this->ensureDocumentIsInAssignedArea($doc);
                return response()->json($doc);
            } catch (Exception $e) {
                return response()->json(['success' => false]);
            }
        }

    public function updateDocumentos(Request $request)
    {
        $id = $request->validate([
            'id' => 'required|integer|exists:documentos,id',
        ])['id'];
        $doc = Documentos::findOrFail($id);
        abort_unless($this->canManageDocumentAction('documentos.update'), 403);
        $this->ensureDocumentIsInAssignedArea($doc);

        $areas = $this->allowedDocumentAreas();
        if ($this->isAllDocumentAreas($doc->area_del_documento)) {
            $areas[] = $doc->area_del_documento;
        }

        $data = $request->validate([
            'titulo' => 'required|string|max:200',
            'area' => ['required', 'string', Rule::in(array_values(array_unique($areas)))],
            'carpeta' => 'nullable|string|max:200',
            'nuevo_documento' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        if ($request->hasFile('nuevo_documento')) {
            $documento = $request->file('nuevo_documento');
            $nombre = bin2hex(random_bytes(16)) . '.pdf';
            $ruta = Storage::disk('local')->putFileAs('documentos', $documento, $nombre);
            if ($ruta === false) {
                throw new \RuntimeException('No fue posible guardar el archivo del documento.');
            }
            $nombreAnterior = is_string($doc->nombre_doc) ? trim($doc->nombre_doc) : '';
            if (
                $nombreAnterior !== ''
                && basename($nombreAnterior) === $nombreAnterior
                && preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]{0,254}\z/D', $nombreAnterior) === 1
            ) {
                Storage::disk('local')->delete('documentos/' . $nombreAnterior);
            }
            $doc->nombre_doc = $nombre;
        }

        $doc->titulo = trim($data['titulo']);
        $doc->area_del_documento = $data['area'];
        $doc->creado_por = Auth::user()->email;
        $doc->carpeta = trim((string) ($data['carpeta'] ?? '')) ?: 'Documentos';
        $doc->save();
        session()->flash('success', 'Documento actualizado correctamente.');

        return response()->json(['success' => true, 'doc' => $doc]);
    }

 public function descargar_formato($id){
    abort_unless(Auth::check(), 403);
    $fecha_hora = Carbon::now();
   try{

        $doc = Documentos::findOrFail($id);
        $this->ensureDocumentIsInAssignedArea($doc);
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
    abort_unless($this->canManageDocumentAction('documentos.delete'), 403);

    $doc = Documentos::findOrFail($id);
    $this->ensureDocumentIsInAssignedArea($doc);
    $nombreArchivo = is_string($doc->nombre_doc) ? trim($doc->nombre_doc) : '';
    $doc->delete();

    if (
        $nombreArchivo !== ''
        && basename($nombreArchivo) === $nombreArchivo
        && preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]{0,254}\z/D', $nombreArchivo) === 1
    ) {
        Storage::disk('local')->delete('documentos/' . $nombreArchivo);
    }

    $pantallazo = is_string($doc->pantallazo) ? $doc->pantallazo : '';
    $nombrePantallazo = basename($pantallazo);
    if (
        strpos($pantallazo, 'img/img_politicas/') === 0
        && preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]{0,254}\z/D', $nombrePantallazo) === 1
    ) {
        Storage::disk('local')->delete('img/img_politicas/' . $nombrePantallazo);
    }

    session()->flash('success', 'Documento eliminado correctamente.');
    return response()->json(['success' => true]);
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
