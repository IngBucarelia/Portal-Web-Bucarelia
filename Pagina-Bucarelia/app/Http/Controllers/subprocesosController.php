<?php

namespace App\Http\Controllers;

use App\Http\Requests\validacionesFormularios;
use App\Mail\contactomail;
use App\Mail\pqrsmail;
use App\Models\Documentos;
use App\Models\Noticias;
use App\Models\token_facebook;
use App\Models\Vacantes;
use Exception;
use Facebook\Facebook;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Mockery\Expectation;
use PHPUnit\TextUI\Configuration\Source;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
//require 'vendor/autoload.php';

class subprocesosController extends Controller
{
  public $token_facebook;
    //inicio logica productos
    public function aceiteGrudo(){
     return view('Productos.AceiteGrudo');
    }

    public function consultaDoc(){
        $doc = Documentos::paginate(10);
      return view('colaboradores.consultardoc',compact('doc'));
    }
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

     public function datapqrs(validacionesFormularios $data){

        $flag_archivo = null;

         if($data['archivo_pqrs']){
              $flag_archivo = $data['archivo_pqrs'];
              unset($data['archivo_pqrs']);
         }




        if ($data->politica_ch == 0) {
            session()->flash('alerta_politica','No se envió la PQRS. Debes aceptar las políticas de tratamiento de datos.');
            return redirect()->back()->with('error','acepta las politicas')->withInput($data->all());
        }

          mail::to('ingdesarrollo@bucarelia.com.co')->send(new pqrsmail($data->all(),$flag_archivo));
         session()->flash('alerta','la PQRS se envió con éxito');
          return redirect()->route('formpqrs');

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
      return view('contacto.docPublicos');
     }

     public function datosContacto(Request $datas){

        if ($datas->politica_ch == 0) {
            session()->flash('alerta_politicas','No se envió los datos. Debes aceptar las políticas de tratamiento de datos.');
            return redirect()->back()->withInput($datas->all());
        }

          $datas->validate([
              'user_name' => 'required|max:60',
              'correocontacto'=>'required|email',
              'celularcontacto'=>'required|regex:/^[0-9]{10}$/',
          ], [
              'user_name.required' => 'ingrese un nombre.',
              'user_name.max' => 'El nombre de usuario no puede tener más de :max:60.',
              'correocontacto.required' => 'El correo electrónico es obligatorio.',
              'correocontacto.email' => 'El correo electrónico debe ser una dirección de correo válida.',
              'celularcontacto.required' => 'El número de celular es obligatorio.',
              'celularcontacto.regex' => 'El número de celular debe tener 10 dígitos numéricos.',
          ]);

          mail::to('otonieltriana93@gmail.com')->send(new contactomail($datas->all()));
          session()->flash('alertacontacto','Los datos se enviaron con éxito');
          return redirect()->route('formContacto');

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
        'titulo_noticia'=>'required|max:50',
        'descripcion'=>'required|max:150',
        'foto_noticia'=>'required|image',
        'text_noticia'=>'required|max:2800',
    ],[
        'titulo_noticia.required'=>'Debe ingresar un título',
        'titulo_noticia.max'=>'El titulo es muy grande max:50',
        'descripcion.required'=>'Debe ingresar una breve descripción',
        'descripcion.max'=>'La descripción es muy grande max:150',
        'foto_noticia.required'=>'Debe agregar una imagen',
        'foto_noticia.image'=>'El archivo debe ser una imagen',
        'text_noticia.required'=>'Debe agregar el texto de la noticia',
        'text_noticia.max'=>'El texto es muy grande',
    ]);

    try {

        $imagen = $request->file('foto_noticia');
        $nombreImagen = uniqid() . '.' . $imagen->extension();
        $rutaImagen = 'img_noticias/'. $nombreImagen;
        Storage::put($rutaImagen, file_get_contents($imagen));




       // return dd($rutaImagen);


        $noticia = new Noticias();
        $noticia->titulo = $request->titulo_noticia;
        $noticia->descripcion =  $request->descripcion;
        $noticia->foto_noticia = $rutaImagen;
        $noticia->texto_noticia = $request->text_noticia;
        $noticia->creado_por = Auth::user()->email;
        $noticia->save();

        session()->flash('alerta', 'Se agregó la noticia con éxito');
        return redirect()->route('noticias');
    } catch(\Exception $e) {
        session()->flash('alerta', 'Ha ocurrido un error al agregar la noticia'. $e->getMessage());
        return redirect()->back();
    }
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


public function actualizado_noticia(Request $post, $id){
    $post->validate([
        'titulo_noticia'=>'required|max:50',
        'descripcion'=>'required|max:150',
    ],[
        'titulo_noticia.required'=>'Debe ingresar un título',
        'titulo_noticia.max'=>'El titulo es muy grande max:50',
        'descripcion.required'=>'Debe ingresar una breve descripción',
        'descripcion.max'=>'La descripción es muy grande max:150',
    ]);

    try{



        $noti = Noticias::find($id);
        $rutaCompleta = public_path('storage/'.$noti->foto_noticia);
        $noti->titulo = $post->titulo_noticia;
        $noti->descripcion = $post->descripcion;
        if($post->hasFile('foto_noticia')){
            unlink($rutaCompleta);
            $imagen = $post->file('foto_noticia');
            $nombreImagen = uniqid() . '.' . $imagen->extension();
            $rutaImagen = 'img_noticias/'. $nombreImagen;
            Storage::put($rutaImagen, file_get_contents($imagen));
            $noti->foto_noticia = $rutaImagen;
        }

        $noti->texto_noticia = $post->text_noticia;
        $noti->creado_por = Auth::user()->email;
        $noti->save();
        session()->flash('alerta','Se actualizo la noticia con éxito');
        return redirect()->back();
    }catch(Exception $e){
        session()->flash('alerta','Ha ocurrido un error'.$e->getMessage());
        return redirect()->back();
    }

}



  // logica para consumir la api de facebook

  public function redireccion(){
    return Socialite::driver('facebook')->redirect();
  }


  public function callbackfacebook(){


        $user = Socialite::driver('facebook')->user();


         re
      return $this->genera_token_largo($user->token);
     // return  redirect()->route('datos_face');
  }


  public function token_fb(Request $request){
      if($request->has('token_fb'))
        return $this->genera_token_largo($request->token_fb);

     return redirect()->back();
  }

  public function genera_token_largo($token)
{
    try {

   //return dd($token);

        // Crea una instancia de Facebook SDK
        $fb = new Facebook([
            'app_id' => '1571935933583355',
            'app_secret' => 'c09287e79b0bdd3b6bff462b7baae39d',
            'default_graph_version' => 'v19.0',
        ]);
        // Realiza la solicitud para intercambiar tokens
        $respuesta_solicitud_token = $fb->get('/me/oauth_access_token?grant_type=fb_exchange_token&fb_exchange_token='.$token);
    } catch (Exception $e) {
        session()->flash('alerta', 'error '.$e->getMessage());
        return redirect()->back();

        // Extrae el token de acceso de larga duración
        $respuesta_token_largo = $respuesta_solicitud_token->getGraphNode();
        $token_largo = $respuesta_token_largo['access_token'];
       //  return dd($token_largo);

        $tk = token_facebook::all();

        if ($tk->count() < 1) {
            // Guarda el token de acceso de corta duración
            $tokenfb = new token_facebook();
            $tokenfb->token = $token_largo;
            $tokenfb->save();

            session()->flash('alerta', 'El token se guardó con éxito');
        } else {
            // Actualiza el token de acceso de corta duración
            $tokenfb = token_facebook::find(1);
            $tokenfb->token = $token_largo;
            $tokenfb->save();

            session()->flash('alerta', 'El token se guardó con éxito');
        }

        return redirect()->back();
    } catch (Exception $e) {
        // Captura excepciones específicas de Facebook SDK
        session()->flash('error', 'Error de Facebook SDK: ' . $e->getMessage());
        return redirect()->back();
    } catch (Exception $e) {
        // Captura excepciones genéricas
        session()->flash('alerta', 'Error interno: ' . $e->getMessage());

        return redirect()->back();
    }
}




  public function trae_Publicaciones($TOKEN_FB)
  {

      // Inicializar el cliente de Facebook
      $fb = new Facebook([
          'app_id' => config('services.facebook.client_id'),
          'app_secret' => config('services.facebook.client_secret'),
          'default_graph_version' => 'v9.0',
          'default_access_token' => $TOKEN_FB,
      ]);

      try {
          // Realizar una solicitud para obtener las publicaciones del usuario
          $response = $fb->get('/me/posts');
          $posts = $response->getGraphNode()['data'];

          // Manejar las publicaciones, por ejemplo, mostrarlas en una vista
          return view('facebook.posts', ['posts' => $posts]);
      } catch (\Facebook\Exceptions\FacebookResponseException $e) {
          // Manejar errores de la API de Facebook
          return response()->json(['error' => $e->getMessage()], 500);
      } catch (\Facebook\Exceptions\FacebookSDKException $e) {
          // Manejar errores del SDK de Facebook
          return response()->json(['error' => $e->getMessage()], 500);
      }
  }







  public function datos_face($token_fb) {
    try {
        $response = Http::get("https://graph.facebook.com/v14.0/me/posts", [
            'access_token' => $token_fb,
            'fields' => 'id,message,created_time,type,attachments{media_type,media_url}'
        ]);

        if ($response->successful()) {
            $posts = $response->json()['data'];

            $videos = [];
            foreach ($posts as $post) {
                if ($post['type'] === 'video') {
                    $videos[] = $post;
                }
            }

            foreach ($videos as &$video) {

                $postId = $video['id'];
                try {
                    $videoResponse = Http::get("https://graph.facebook.com/{$postId}", [
                        'access_token' => $this->token_facebook,
                        'fields' => 'source,attachments{media_type,media_url}',
                    ]);

                    if ($videoResponse->successful()) {
                        $videoData = $videoResponse->json();


                        if (isset($videoData['attachments']['data'][0]['media_type']) && $videoData['attachments']['data'][0]['media_type'] === 'video') {
                            if (isset($videoData['attachments']['data'][0]['media_url'])) {
                                $videoUrl = $videoData['attachments']['data'][0]['media_url'];
                            } else {
                                $videoUrl = null;
                            }
                        } else {
                            $videoUrl = $videoData['source'] ?? null;
                        }

                        $video['video_url'] = $videoUrl;
                    }
                } catch (\Exception $e) {

                    $video['video_url'] = null;
                }
            }

            return view('Noticias.multimedia', compact('videos'));
        } else {
            return back()->with('error', 'Error al obtener las publicaciones de Facebook.');
        }
    } catch (\Exception $e) {

        return back()->with('error', 'Error al obtener las publicaciones de Facebook.');
    }
}


public function multimedia(){
  return view('Noticias.multimedia');
}

}
