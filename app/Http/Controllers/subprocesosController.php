<?php

namespace App\Http\Controllers;

use App\Http\Requests\validacionesFormularios;
use App\Mail\contactomail;
use App\Mail\pqrsmail;
use App\Models\Documentos;
use App\Models\Noticias;
use App\Models\Vacantes;
use App\Models\Circular;
use App\Models\Pqrs;
use App\Models\Detalle_descarga;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Mockery\Expectation;
use PHPUnit\TextUI\Configuration\Source;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB; // Añade esto al inicio del controlador


class subprocesosController extends Controller
{

    //inicio logica productos
    public function aceiteGrudo(){
     return view('Productos.AceiteGrudo');
    }

    public function consultaDoc(Request $request)
        {
            try {

                $query = Documentos::query();

                /* =====================================================
                FILTRO POR ROL / ÁREA
                ===================================================== */

                if (!Auth::user()->tienePermiso('documentos.manage')) {

                    $area = Auth::user()->area_de_trabajo;

                    $query->where(function ($q) use ($area) {

                        if ($area === 'Agronómico ing') {
                            $q->whereIn('area_del_documento', [
                                'Agronómico ing',
                                'todas',
                                'Agronómico general'
                            ]);

                        } elseif ($area === 'Planta ing') {
                            $q->whereIn('area_del_documento', [
                                'Planta ing',
                                'todas',
                                'Asistentes Planta'
                            ]);

                        } else {
                            $q->whereIn('area_del_documento', [
                                $area,
                                'todas'
                            ]);
                        }
                    });
                }

                /* =====================================================
                FILTRO DE BÚSQUEDA GLOBAL
                ===================================================== */

                if ($request->filled('buscar')) {

                    $buscar = $request->buscar;

                    $query->where(function ($q) use ($buscar) {
                        $q->where('titulo', 'like', "%{$buscar}%")
                        ->orWhere('carpeta', 'like', "%{$buscar}%")
                        ->orWhere('area_del_documento', 'like', "%{$buscar}%");
                    });
                }

                /* =====================================================
                ORDEN + PAGINACIÓN
                ===================================================== */

                $doc = $query
                    ->orderBy('carpeta', 'asc')
                    ->paginate(7)
                    ->withQueryString(); // mantiene filtros al paginar

                $circulares = Circular::all();

                return view('colaboradores.consultardoc', compact('doc', 'circulares'));

            } catch (\Exception $e) {

                session()->flash('alerta', 'Ha ocurrido un error: ' . $e->getMessage());
                return view('auth.login');
            }
        }



    public function obtenerDetallesUsuarios($documentoId)
    {
        try {
            $datosUsuarios = Detalle_descarga::where('id_documento', $documentoId)->orderBy('fecha_hora','desc')
            ->paginate(10);
            return response()->json($datosUsuarios);
        } catch (\Exception $e) {
            session()->flash('alerta','Ha ocurrido un error: '.$e->getMessage());
             return redirect()->back();

        }

    }

    // inicio circulaes
    public function crear(){
        return view('colaboradores.form-circular');
    }

    public function agregar(Request $request){
          $documento = $request->file('documento');
          $nombredoc = uniqid() . '.' . $documento->getClientOriginalExtension();
          $rutadoc = 'documentos/'. $nombredoc;
          Storage::put($rutadoc, file_get_contents($documento));

          try{
            $fecha = Carbon::now();
            $circular = new Circular();
            $circular->fecha = $fecha->toDateString();
            $circular->tema = $request->tema;
            $circular->nombre_doc = $nombredoc;
            $circular->save();
            session()->flash('alerta_circular','Se agrego la circular con éxito');
            return redirect()->back();

          }catch(Exception $e){
            session()->flash('alerta_circular','Ha ocurrido un error: '.$e->getMessage());
             return redirect()->back();
          }

    }

    public function show($id)
    {
        $circular = Circular::findOrFail($id);
        return response()->json($circular);
    }

    public function update(Request $request, $id)
    {

        $fecha = Carbon::now();
        $circular = Circular::findOrFail($id);
        $circular->fecha = $fecha->toDateString();
        $circular->tema = $request->input('tema');

                if($request->documento){

                    $rutaCompleta = public_path('storage/documentos/'.$circular->nombre_doc);
                    unlink($rutaCompleta);

                    $documento = $request->file('documento');
                    $nombredoc = uniqid() . '.' . $documento->getClientOriginalExtension();
                    $rutadoc = 'documentos/'. $nombredoc;
                    Storage::put($rutadoc, file_get_contents($documento));
                    $circular->nombre_doc = $nombredoc;
                }
                $circular->save();
                session()->flash('alerta','Se actualizó la circular con éxito');
                return redirect()->back();

    }
        public function destroy($id)
   {

        $circular = Circular::find($id);

        if ($circular) {
            $circular->delete();
            return response()->json(['alerta' => true]);
        } else {
            return response()->json(['alerta' => false, 'message' => 'Documento no encontrado'], 404);
        }
   }
    // fin circulares

    public function aceitePalmiste(){
      return  view('Productos.AceitePalmiste');
    }
    public function tortaPalmiste(){
       return view('Productos.TortaPalmiste');
    }

    public function cascarilla(){
      return  view('Productos.cascarilla');
    }
    public function racimo(){
        return view('Productos.racimo');
    }
    //fin logica producto


     //inicio logica pqrs
     public function formPqrs(){
      return view('PQRS.FormularioPqrs');
     }

         public function datapqrs(validacionesFormularios $data)
    {
        $flag_archivo = null;

        // Verificar si se envió un archivo
        if ($data->hasFile('archivo_pqrs')) {
            $flag_archivo = $data->file('archivo_pqrs');
        }

        try {
            // Lógica para generar el radicado
            $numero_radicado = Pqrs::generateConsecutiveRadicado();

            // Crear la PQRS en la tabla `pqrs`
            $pqrs = Pqrs::create([
                'radicado' => $numero_radicado,
                'respuesta' => null, // Inicialmente no hay respuesta
                'respondidoPor' => null, // Inicialmente no hay quien responda
                'archivo' => $flag_archivo ? $flag_archivo->getClientOriginalName() : null, // Guardar el nombre del archivo si existe
            ]);

            // Guardar el archivo en la tabla `documentos` si existe
            if ($flag_archivo) {
                $nombreArchivo = time() . '_' . $flag_archivo->getClientOriginalName();
                $rutaArchivo = $flag_archivo->storeAs('documentos', $nombreArchivo);

                Documentos::create([
                    'titulo' => 'Documento PQRS ' . $numero_radicado,
                    'nombre_doc' => file_get_contents($flag_archivo->getRealPath()), // Guardar el archivo como BLOB
                    'area_del_documento' => 'PQRS',
                    'creado_por' => 'Sistema',
                    'carpeta' => 'PQRS/' . $numero_radicado,
                ]);
            }

            // Validar si se aceptaron las políticas
            if ($data->politica_ch == 0) {
                session()->flash('alerta_politica', 'No se envió la PQRS. Debes aceptar las políticas de tratamiento de datos.');
                return redirect()->back()->with('error', 'acepta las politicas')->withInput($data->all());
            }

            // Enviar correo electrónico
            Mail::to('pqrs@bucarelia.com.co')->send(new pqrsmail($data->all(), $flag_archivo, $numero_radicado));

            // Mensaje de éxito
            session()->flash('alerta', 'La PQRS se envió con éxito. Su respuesta se dará a más tardar, 15 días hábiles. El número de radicado es: ' . $numero_radicado . ' Con este radicado podrás consultar la respuesta en nuestra página.');
            return redirect()->route('formpqrs');
        } catch (Exception $e) {
            // Registrar el error en los logs
            Log::error('Error al enviar la PQRS: ' . $e->getMessage());
            session()->flash('alerta', 'No se ha podido enviar la PQRS');
            return redirect()->back();
        }
    }
    
    
    
    
    /*
    
    public function datapqrs(validacionesFormularios $data)
    {

        $flag_archivo = null;

        if ($data['archivo_pqrs']) {
            $flag_archivo = $data['archivo_pqrs'];
            unset($data['archivo_pqrs']);
        }
        try {


            //logica para el radiado
            $numero_radicado = Pqrs::generateConsecutiveRadicado();
            Pqrs::Create([
                'radicado' => $numero_radicado,
            ]);

            if ($data->politica_ch == 0) {
                session()->flash('alerta_politica', 'No se envió la PQRS. Debes aceptar las políticas de tratamiento de datos.');
                return redirect()->back()->with('error', 'acepta las politicas')->withInput($data->all());
            }

            mail::to('pqrs@bucarelia.com.co')->send(new pqrsmail($data->all(), $flag_archivo, $numero_radicado));
            session()->flash('alerta', 'la PQRS se envió con éxito.  Su respuesta se dará a mas tardar, 15 días hábiles. El numero de radicado es: ' . $numero_radicado . ' Con este radicado podrás consultar la respuesta en nuestra página');
            return redirect()->route('formpqrs');
        } catch (Exception $e) {
            session()->flash('alerta', 'No se ha podido enviar la PQRS');
            return redirect()->back();
        }
    }*/

    public function consultaPqrs()
    {
        return view('PQRS.consultaPqrs');
    }

    public function datosRadicado(Request $request)
    {
        $respuestaPqrs = Pqrs::where('radicado', $request->radicado)->first();

        if ($respuestaPqrs) {
            return response()->json(['respuesta' => $respuestaPqrs->respuesta]);
        } else {
            return response()->json(['respuesta' => 'No se encontró el radicado.'], 404);
        }
    }

    public function responderPqrs()
    {
        $radicados = Pqrs::select('radicado')->orderBy('radicado', 'desc')->get();
        return view('colaboradores.vista_admin.respuestaPqrs', compact('radicados'));
    }
    public function datosResponder(Request $request)
        {
            $request->validate([
                'radicado' => 'required',
                'respuesta' => 'required|string|min:5', // Reducir el mínimo
            ], [
                'radicado.required' => 'Debe seleccionar un radicado.',
                'respuesta.required' => 'La respuesta es obligatoria.',
                'respuesta.string' => 'La respuesta debe ser un texto válido.',
                'respuesta.min' => 'La respuesta debe tener al menos 5 caracteres.', // Mensaje más claro
            ]);

            try {
                $pqrs = Pqrs::where('radicado', $request->radicado)->first();
                if (!$pqrs) {
                    return redirect()->back()->withErrors(['radicado' => 'El radicado seleccionado no es válido.']);
                }

                if ($pqrs->respuesta) {
                    session()->flash('alerta_respuesta_pqrs', 'El radicado ya tiene una respuesta.');
                    return redirect()->back();
                }

                $pqrs->update([
                    'respuesta' => trim($request->respuesta), // Elimina espacios en blanco
                    'respondidoPor' => Auth::user()->email,
                ]);

                session()->flash('alerta_respuesta_pqrs', 'Se respondió con éxito la PQRS.');
                return redirect()->back();
            } catch (Exception $e) {
                session()->flash('alerta_respuesta_pqrs', 'No se respondió la PQRS. Ha ocurrido un error: ' . $e->getMessage());
                return redirect()->back();
            }
        }
     public function atencionClientes(){
       return  view('PQRS.AtencionCliente');
     }
     public function gestionPqrs(){
        return view('PQRS.GestionPqrs');

     }

     //fin logica pqrs

     //INICIO LOGICA CONTACTANOS

     public function formContacto(){
      return view('contacto.formContacto');
     }

     public function trabajeConNosotros(){
        try{
            $vacantes = Vacantes::all();
            return view('contacto.trabajeConNosotros',compact('vacantes'));

        }catch(Exception $e){
            session()->flash('alerta','Ha ocurrido un error'.$e->getMessage());
            return redirect()->back();

        }
     }
     public function registrar_vacante(){
       return view('contacto.vistas_admin_vacante.formulario_vacantes');

     }
     public function vacante(Request $post){

         $post->validate([
             'cargo' => 'required',
             'descripcion' => ['required', 'max:500', function ($attribute, $value, $fail) {
                // Verificar si el valor es igual al mensaje por defecto
                if ($value === 'Por favor, describe brevemente el detalle de la vacante.') {
                    // Si es igual al mensaje por defecto, fallar la validación
                    $fail('El campo descripción es obligatorio.');
                }
            }],
             'convocatoria_va' => 'required',
             'estado_va' => 'required'
            ], [
                'cargo.required' => 'Ingresa el cargo',
                'descripcion.required' => 'Ingresa una descripción',
                'convocatoria_va.required' => 'Debe seleccionar una opción',
                'estado_va.required' => 'Debe seleccionar una opción'
            ]);

        try{
            $va = new Vacantes();
            $va->cargo = $post->cargo;
            $va->estado = $post->estado_va;
            $va->convocatoria = $post->convocatoria_va;
            $va->descripcion = $post->descripcion;
            $va->creado_por = Auth::user()->email;

            $va->save();
            session()->flash('alerta','Se agregó la vacante con éxito');
            return redirect()->back();
        }catch(ValidationException $e){
            session()->flash('alerta','Ha ocurrido un error'.$e->getMessage());
          return  redirect()->back();
        }
     }

     public function actualizar_vacante($id){
            try{
                $va = Vacantes::find($id);
                return view('contacto.vistas_admin_vacante.actualizar_vacante',compact('va'));

            }catch(Exception $e){
                session()->flash('alerta','Ha ocurrido un error '.$e->getMessage());
                return redirect()->back();
            }

     }

     public function actualiza_datos_vacante(Request $post, $id){

         try{

            $va = Vacantes::find($id);
            $va->cargo = $post->cargo;
            $va->estado = $post->estado_va;
            $va->convocatoria = $post->convocatoria_va;
            $va->descripcion = $post->descripcion;
            $va->save();
            if(!(session()->has('alerta_actualizado'))){
                session()->flash('alerta_actualizado','Se actualizo la vacante con éxito');

            }
            return redirect()->route('actualizar_vacante',compact('id'));

        }catch(ValidationException $e){
            session()->flash('alerta_actualizado','Ha ocurrido un error al intentar actualizar el usuario '.$e->getMessage());
            return redirect()->route('actualizar_vacante',compact('id'));
        }

     }

     public function eliminar_vacante($id){

        try{
            $va = Vacantes::find($id)->delete();

            session()->flash('alerta','Se eliminó la vacante con éxito');
            return redirect()->back();

        }catch(Exception $e){
            session()->flash('alerta','Ha ocurrido un error '.$e->getMessage());
        }

     }


     public function docPublicos(){
        try{
              $doc = Documentos::where('area_del_documento','Documentos Públicos')->get();
              return view('contacto.docPublicos',compact('doc'));
        }catch(Exception $e){
            return redirect()->back();
        }
     }

      public function getDatos(Request $request)
     {
         $carpeta = $request->input('carpeta_nombre');
         $datos = Documentos::where('carpeta', $carpeta)->paginate(5);

         return response()->json($datos);
     }


       public function datosContacto(Request $request)
        {
            try {
                // Validación de los datos
                $validatedData = $request->validate([
                    'user_name' => 'required|max:60',
                    'correocontacto' => 'required|email',
                    'celularcontacto' => 'required|regex:/^[0-9]{10}$/',
                    'motivo' => 'required',
                    'politica_ch' => 'accepted',
                ]);

                Log::info('Validación pasada con éxito', $validatedData);

                // Envío de correo
                Mail::to('pqrs@bucarelia.com.co')->send(new ContactoMail($validatedData));

                Log::info('Correo enviado correctamente');

                session()->flash('alertacontacto', 'Los datos se enviaron con éxito. Nosotros lo contactaremos.');
                return redirect()->route('formContacto');

            } catch (Exception $e) {
                Log::error('Error en datosContacto: ' . $e->getMessage());

                // Mostrar el error en la vista
                return back()->withErrors(['error' => 'Error: ' . $e->getMessage()]);
            }
        }

  public function agronomico(){
    return view('colaboradores.agronomicos');
  }


// logica para gestionar noticias
public function detalle_noticia($id){
    $noticia = Noticias::find($id);
    return view('Noticias.detalle_noticias',compact('noticia'));
 }
 

public function registrar_noticia(){
    return view('Noticias.crear_noticias');
}


public function crear_noticia(Request $request)
{
    $request->validate([
        'titulo_noticia' => 'required|max:50',
        'descripcion' => 'required|max:150',
        'foto_noticia' => 'required',
        'foto_noticia.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Añadido tipos y tamaño máximo
        'text_noticia' => 'required|max:2800',
    ], [
        'titulo_noticia.required' => 'Debe ingresar un título',
        'titulo_noticia.max' => 'El título es muy grande, max:50 caracteres',
        'descripcion.required' => 'Debe ingresar una breve descripción',
        'descripcion.max' => 'La descripción es muy grande, max:150 caracteres',
        'foto_noticia.required' => 'Debe agregar al menos una imagen',
        'foto_noticia.*.image' => 'El archivo debe ser una imagen (jpeg, png, jpg, gif)',
        'foto_noticia.*.max' => 'La imagen no debe pesar más de 2MB',
        'text_noticia.required' => 'Debe agregar el texto de la noticia',
        'text_noticia.max' => 'El texto es muy grande, max:2800 caracteres',
    ]);

    try {
        $rutasImagenes = []; 

        // Asegurarnos de que siempre trabajamos con un array
        $imagenes = is_array($request->file('foto_noticia')) ? $request->file('foto_noticia') : [$request->file('foto_noticia')];

        // Crear el directorio si no existe
        $directorio = public_path('storage/img_noticias');
        if (!file_exists($directorio)) {
            mkdir($directorio, 0755, true);
        }

        foreach ($imagenes as $imagen) {
            // Nombre más único con timestamp
            $nombreImagen = 'noticia_'.time().'_'.uniqid().'.'.$imagen->extension();
            $rutaRelativa = 'img_noticias/'.$nombreImagen;
            
            // Mover la imagen
            $imagen->move(public_path('storage/img_noticias'), $nombreImagen);
            
            $rutasImagenes[] = $rutaRelativa;
        }

        $noticia = new Noticias();
        $noticia->titulo = $request->titulo_noticia;
        $noticia->descripcion = $request->descripcion;
        $noticia->foto_noticia = json_encode($rutasImagenes);
        $noticia->texto_noticia = $request->text_noticia;
        $noticia->creado_por = Auth::user()->email;
        $noticia->save();

        return redirect()->route('noticias')->with('alerta', 'Se agregó la noticia con éxito');
    } catch (\Exception $e) {
        // Log del error para debugging
        Log::error('Error al crear noticia: '.$e->getMessage());
        
        // Eliminar imágenes que pudieron haberse subido antes del error
        if (!empty($rutasImagenes)) {
            foreach ($rutasImagenes as $ruta) {
                if (file_exists(public_path('storage/'.$ruta))) {
                    unlink(public_path('storage/'.$ruta));
                }
            }
        }

        return redirect()->back()->withInput()->with('alerta', 'Error al agregar la noticia: '.$e->getMessage());
    }
}

public function index()
{
    $añoActual = now()->year;

    // 1. Vamos a forzar el filtro y ver qué nos trae la base de datos
    $query = Noticias::whereYear('created_at', $añoActual)
                     ->orderBy('created_at', 'desc');
    
    // DEBUG: Descomenta la siguiente línea para ver la consulta SQL exacta que se está ejecutando
    // dd($query->toSql(), $query->getBindings());

    $noticiasBase = $query->get();

    // 2. Si aquí te siguen saliendo noticias de otros años, es que 'created_at' 
    // en tu DB no es de tipo timestamp/date o tiene un formato raro.
    
    $noticias = $noticiasBase->groupBy(function($item) {
        return \Carbon\Carbon::parse($item->created_at)->format('Y-m');
    });

    $mesActual = now()->format('Y-m');

    return view('noticias.index', compact('noticias', 'mesActual'));
}
 public function actualizar_noticia($id){
    $noticia = Noticias::find($id);

    return view('Noticias.form_actualizar_noticia',compact('noticia'));

 }



 public function eliminar_noticia($id){

    try{

        $noticia = Noticias::find($id);
        $rutaCompleta = public_path('storage/'.$noticia->foto_noticia);
        $noticia->delete();
        unlink($rutaCompleta);
        session()->flash('alerta','Se eliminó la noticia con éxito');
        return redirect()->route('noticias');

    }catch(\Exception $e){
        session()->flash('alerta','Ha ocurrido un error '.$e->getMessage());
        return redirect()->route('noticias');

    }

 }


 public function actualizado_noticia(Request $post, $id)
{
    $post->validate([
        'titulo_noticia' => 'required|max:50',
        'descripcion' => 'required|max:150',
        'foto_noticia.*' => 'image', // Validar que cada archivo sea imagen
    ], [
        'titulo_noticia.required' => 'Debe ingresar un título',
        'titulo_noticia.max' => 'El título es muy grande, máximo 50 caracteres',
        'descripcion.required' => 'Debe ingresar una breve descripción',
        'descripcion.max' => 'La descripción es muy grande, máximo 150 caracteres',
        'foto_noticia.image' => 'Cada archivo debe ser una imagen',
    ]);

    try {
        $noti = Noticias::find($id);

        // Actualizar título y descripción
        $noti->titulo = $post->titulo_noticia;
        $noti->descripcion = $post->descripcion;

        // Limpiar imágenes antiguas (si es necesario)
        $imagenesExistentes = json_decode($noti->foto_noticia, true) ?: [];
        foreach ($imagenesExistentes as $imagen) {
            $rutaCompleta = public_path('storage/' . $imagen);
            if (file_exists($rutaCompleta)) {
                unlink($rutaCompleta); // Eliminar imagen del almacenamiento
            }
        }

        // Agregar nuevas imágenes
        $nuevasImagenes = []; // Arreglo para guardar las nuevas imágenes
        if ($post->hasFile('foto_noticia')) {
            foreach ($post->file('foto_noticia') as $imagen) {
                $nombreImagen = uniqid() . '.' . $imagen->extension();
                $rutaImagen = 'img_noticias/' . $nombreImagen;
                Storage::put($rutaImagen, file_get_contents($imagen)); // Guardar la imagen
                $nuevasImagenes[] = $rutaImagen; // Agregar la nueva imagen a la lista
            }
            // Guardar solo las nuevas imágenes en la base de datos
            $noti->foto_noticia = json_encode($nuevasImagenes);
        } else {
            // Si no hay nuevas imágenes, se mantiene la anterior
            $noti->foto_noticia = json_encode($imagenesExistentes);
        }

        $noti->texto_noticia = $post->text_noticia;
        $noti->creado_por = Auth::user()->email;
        $noti->save();

        session()->flash('alerta', 'La noticia se actualizó con éxito');
        return redirect()->route('noticias'); // Asegúrate de redirigir a la vista de noticias
    } catch (Exception $e) {
        session()->flash('alerta', 'Ha ocurrido un error: ' . $e->getMessage());
        return redirect()->back();
    }
}


public function multimedia(){
  return view('Noticias.multimedia');
}

}
