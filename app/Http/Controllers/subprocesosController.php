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
        $user = Auth::user();
        abort_unless($user, 403);
        abort_unless($user->tieneAlgunPermiso([
            'documentos.view',
            'documentos.manage',
            'documentos.documento.create',
            'documentos.politica.create',
            'documentos.circular.create',
            'documentos.update',
            'documentos.delete',
        ]), 403);

        $query = Documentos::query();
        $areasAsignadas = $this->assignedDocumentAreas();

        $query->where(function ($q) use ($areasAsignadas) {
            $q->whereIn('area_del_documento', $areasAsignadas)
                ->orWhereIn('area_del_documento', ['todas', 'Todas las áreas', 'Todas las areas']);
            });

        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar');
            $query->where(function ($q) use ($buscar) {
                $q->where('titulo', 'like', "%{$buscar}%")
                    ->orWhere('carpeta', 'like', "%{$buscar}%")
                    ->orWhere('area_del_documento', 'like', "%{$buscar}%");
            });
        }

        $documentos = $query
            ->select([
                'id',
                'titulo',
                'carpeta as categoria',
                'area_del_documento as area',
                'created_at as fecha',
            ])
            ->selectRaw('CASE WHEN LENGTH(nombre_doc) <= 255 THEN nombre_doc ELSE NULL END as archivo_nombre')
            ->selectRaw(
                "CASE WHEN LOWER(COALESCE(carpeta, '')) IN (?, ?) THEN ? ELSE ? END as tipo",
                ['políticas', 'politicas', 'Política', 'Documento']
            );

        $circulares = Circular::query()
            ->select([
                'id',
                'tema as titulo',
            ])
            ->selectRaw('? as categoria', ['Circular'])
            ->selectRaw('? as area', ['Todas las áreas'])
            ->selectRaw('created_at as fecha')
            ->selectRaw('nombre_doc as archivo_nombre')
            ->selectRaw('? as tipo', ['Circular']);

        if ($request->filled('buscar')) {
            $circulares->where('tema', 'like', '%' . $request->input('buscar') . '%');
        }

        $union = $documentos->toBase()->unionAll($circulares->toBase());
        $items = DB::query()
            ->fromSub($union, 'document_items')
            ->orderByDesc('fecha')
            ->paginate(10)
            ->withQueryString();

        $items->getCollection()->transform(function ($item) {
            $nombreArchivo = is_string($item->archivo_nombre) ? trim($item->archivo_nombre) : '';
            $nombreValido = $nombreArchivo !== ''
                && basename($nombreArchivo) === $nombreArchivo
                && preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]{0,254}\z/D', $nombreArchivo) === 1;
            $rutaArchivo = $nombreValido
                ? public_path('storage/documentos/' . $nombreArchivo)
                : null;

            $item->archivo_url = $rutaArchivo && is_file($rutaArchivo)
                ? route('verpdf', $nombreArchivo)
                : null;
            $item->archivo_nombre = $item->archivo_url ? $nombreArchivo : null;
            $item->area_display = in_array(
                mb_strtolower(trim((string) $item->area)),
                ['todas', 'todas las áreas', 'todas las areas'],
                true
            ) ? 'Todas las áreas' : $item->area;
            $item->fecha = $item->fecha ? Carbon::parse($item->fecha) : null;
            return $item;
        });

        $areasDocumento = $this->allowedDocumentAreas();
        $canCreateDocument = $this->canManageDocumentAction('documentos.documento.create');
        $canCreatePolicy = $this->canManageDocumentAction('documentos.politica.create');
        $canCreateCircular = $this->canManageDocumentAction('documentos.circular.create');
        $canUpdateDocs = $this->canManageDocumentAction('documentos.update');
        $canDeleteDocs = $this->canManageDocumentAction('documentos.delete');

        return view('colaboradores.consultardoc', compact(
            'items',
            'areasDocumento',
            'canCreateDocument',
            'canCreatePolicy',
            'canCreateCircular',
            'canUpdateDocs',
            'canDeleteDocs'
        ));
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
        abort_unless($this->canManageDocumentAction('documentos.circular.create'), 403);
        return redirect()->route('consultaDoc', ['modal' => 'circular']);
    }

    public function agregar(Request $request){
        abort_unless($this->canManageDocumentAction('documentos.circular.create'), 403);

        $data = $request->validate([
            'tema' => 'required|string|max:255',
            'documento' => 'required|file|mimes:pdf|max:20480',
        ], [
            'tema.required' => 'El tema de la circular es obligatorio.',
            'documento.required' => 'Selecciona el archivo PDF de la circular.',
            'documento.mimes' => 'La circular debe estar en formato PDF.',
            'documento.max' => 'El archivo no debe superar los 20 MB.',
        ]);

        $documento = $request->file('documento');
        $nombre = bin2hex(random_bytes(16)) . '.pdf';
        $ruta = Storage::disk('local')->putFileAs('documentos', $documento, $nombre);

        if ($ruta === false) {
            throw new \RuntimeException('No fue posible guardar el archivo de la circular.');
        }

        $circular = new Circular();
        $circular->fecha = Carbon::now()->toDateString();
        $circular->tema = trim($data['tema']);
        $circular->nombre_doc = $nombre;
        $circular->save();

        return redirect()->route('consultaDoc')->with('success', 'Circular agregada correctamente.');
    }

    public function show($id)
    {
        abort_unless($this->canManageDocumentAction('documentos.update'), 403);
        $circular = Circular::findOrFail($id);
        return response()->json($circular);
    }

    public function update(Request $request, $id)
    {
        abort_unless($this->canManageDocumentAction('documentos.update'), 403);
        $data = $request->validate([
            'tema' => 'required|string|max:255',
            'documento' => 'nullable|file|mimes:pdf|max:20480',
        ]);
        $fecha = Carbon::now();
        $circular = Circular::findOrFail($id);
        $circular->fecha = $fecha->toDateString();
        $circular->tema = trim($data['tema']);

        if ($request->hasFile('documento')) {
            $documento = $request->file('documento');
            $nombre = bin2hex(random_bytes(16)) . '.pdf';
            $ruta = Storage::disk('local')->putFileAs('documentos', $documento, $nombre);
            if ($ruta === false) {
                throw new \RuntimeException('No fue posible guardar el archivo de la circular.');
            }
            Storage::disk('local')->delete('documentos/' . basename($circular->nombre_doc));
            $circular->nombre_doc = $nombre;
        }

        $circular->save();
        session()->flash('success', 'Circular actualizada correctamente.');
        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('consultaDoc');
    }

    public function destroy($id)
    {
        abort_unless($this->canManageDocumentAction('documentos.delete'), 403);
        $circular = Circular::findOrFail($id);
        $circular->delete();
        Storage::disk('local')->delete('documentos/' . basename($circular->nombre_doc));
        session()->flash('success', 'Circular eliminada correctamente.');

        return response()->json(['alerta' => true]);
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
