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
    private function ensureCanManagePqrs(): void
    {
        abort_unless((bool) Auth::user()?->tienePermiso('pqrs.manage'), 403);
    }

    private function detallesFormularioPqrs(validacionesFormularios $request): array
    {
        $campos = [
            'peticion',
            'quejareclamo',
            'reconocimiento',
            'sugerencia',
            'anonimo',
            'empleados',
            'contratista',
            'visitante',
            'comunidad',
            'proveedor',
            'conductor',
            'cual',
            'recepcion',
            'celular_ch',
            'correorespuesta_ch',
            'nombre',
            'celular',
            'correorespuesta',
            'direccion',
            'descripcion',
            'politica_ch',
        ];
        $detalles = [];

        foreach ($campos as $campo) {
            $valor = $request->input($campo);
            if (is_scalar($valor)) {
                $detalles[$campo] = $valor;
            }
        }

        if (($detalles['anonimo'] ?? null) === 'Anónimo') {
            unset(
                $detalles['nombre'],
                $detalles['celular'],
                $detalles['correorespuesta'],
                $detalles['direccion']
            );
        }

        return $detalles;
    }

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
     public function pqrs(){
      return view('PQRS.pqrs');
     }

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

        if ($data->politica_ch == 0) {
            session()->flash('alerta_politica', 'No se envió la PQRS. Debes aceptar las políticas de tratamiento de datos.');

            return redirect()
                ->back()
                ->with('error', 'acepta las politicas')
                ->withInput($data->except('archivo_pqrs'));
        }

        try {
            // Lógica para generar el radicado
            $numero_radicado = Pqrs::generateConsecutiveRadicado();

            DB::transaction(function () use ($data, $flag_archivo, $numero_radicado): void {
                Pqrs::create([
                    'radicado' => $numero_radicado,
                    'datos' => $this->detallesFormularioPqrs($data),
                    'respuesta' => null,
                    'respondidoPor' => null,
                    'archivo' => $flag_archivo ? $flag_archivo->getClientOriginalName() : null,
                ]);

                if ($flag_archivo) {
                    $nombreArchivo = time() . '_' . $flag_archivo->getClientOriginalName();
                    $flag_archivo->storeAs('documentos', $nombreArchivo);

                    Documentos::create([
                        'titulo' => 'Documento PQRS ' . $numero_radicado,
                        'nombre_doc' => file_get_contents($flag_archivo->getRealPath()),
                        'area_del_documento' => 'PQRS',
                        'creado_por' => 'Sistema',
                        'carpeta' => 'PQRS/' . $numero_radicado,
                    ]);
                }
            });

            try {
                Mail::to('pqrs@bucarelia.com.co')->send(new pqrsmail($data->all(), $flag_archivo, $numero_radicado));
            } catch (Exception $e) {
                Log::error('La PQRS ' . $numero_radicado . ' se guardó, pero no se pudo enviar su notificación: ' . $e->getMessage());
                session()->flash(
                    'alerta',
                    'Tu PQRS quedó registrada con el radicado ' . $numero_radicado . '. No se pudo enviar el aviso por correo, pero el equipo podrá verla en la gestión de PQRS.'
                );

                return redirect()->route('formpqrs');
            }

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
        $validated = $request->validate([
            'radicado' => ['required', 'string', 'max:50'],
        ]);

        $radicado = strtoupper(trim($validated['radicado']));
        $pqrs = Pqrs::where('radicado', $radicado)->first();

        if (!$pqrs) {
            return response()->json([
                'estado' => 'no_encontrada',
                'mensaje' => 'No encontramos una PQRS con ese número de radicado. Verifica el dato e inténtalo de nuevo.',
            ], 404);
        }

        if (blank($pqrs->respuesta)) {
            return response()->json([
                'estado' => 'pendiente',
                'mensaje' => 'Encontramos tu solicitud, pero todavía no tiene una respuesta registrada. Puedes volver a consultar más adelante.',
            ]);
        }

        return response()->json([
            'estado' => 'respondida',
            'respuesta' => $pqrs->respuesta,
        ]);
    }

    public function responderPqrs()
    {
        $this->ensureCanManagePqrs();

        $pqrs = Pqrs::orderByDesc('created_at')->get();

        return view('colaboradores.vista_admin.respuestaPqrs', compact('pqrs'));
    }

    public function datosResponder(Request $request)
    {
        $this->ensureCanManagePqrs();

        $data = $request->validate([
            'radicado' => 'required|string|exists:pqrs,radicado',
            'respuesta' => 'required|string|min:5|max:300',
            '_modal' => 'nullable|in:responder',
        ], [
            'radicado.required' => 'Debe seleccionar una PQRS.',
            'radicado.exists' => 'El radicado seleccionado no es válido.',
            'respuesta.required' => 'La respuesta es obligatoria.',
            'respuesta.min' => 'La respuesta debe tener al menos 5 caracteres.',
            'respuesta.max' => 'La respuesta no puede superar los 300 caracteres.',
        ]);

        $pqrs = Pqrs::where('radicado', $data['radicado'])->firstOrFail();
        if ($pqrs->respuesta) {
            return redirect()
                ->back()
                ->withErrors(['respuesta' => 'Esta PQRS ya tiene una respuesta.'])
                ->withInput();
        }

        $pqrs->update([
            'respuesta' => trim($data['respuesta']),
            'respondidoPor' => Auth::user()->email,
        ]);

        return redirect()
            ->route('responderPqrs')
            ->with('success', 'Se respondió con éxito la PQRS.');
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
    abort_unless((bool) auth()->user()?->tienePermiso('sitio_publico.manage'), 403);
    return redirect()->route('admin.noticias.index');
}

public function crear_noticia(Request $request)
{
    return app(NoticiaController::class)->store($request);
}

public function index()
{
    $añoActual = now()->year;
    $noticias = Noticias::whereYear('created_at', $añoActual)
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->created_at)->format('Y-m');
        });
    $mesActual = now()->format('Y-m');

    return view('noticias.index', compact('noticias', 'mesActual'));
}

public function actualizar_noticia($id){
    abort_unless((bool) auth()->user()?->tienePermiso('sitio_publico.manage'), 403);
    return redirect()->route('admin.noticias.index');
}

public function eliminar_noticia($id){
    $noticia = Noticias::findOrFail($id);
    return app(NoticiaController::class)->destroy($noticia);
}

public function actualizado_noticia(Request $post, $id)
{
    $noticia = Noticias::findOrFail($id);
    return app(NoticiaController::class)->update($post, $noticia);
}


public function multimedia(){
  return view('Noticias.multimedia');
}

}
