<?php

namespace App\Http\Controllers;

use App\Http\Requests\validacionesFormularios;
use App\Mail\contactomail;
use App\Mail\pqrsmail;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use PHPUnit\TextUI\Configuration\Source;

class subprocesosController extends Controller
{
  public $token_facebook = "EAALGc2BZAc4UBOxn9wMvCnMRtnwJv9lZAe0YApOiZAXHWi3orZAcvUOh3aBZB35pUdKIIOlbWbkQTuQiYpxkxazJF8BoO9h7d6UrlYovH8J3laH3yaZAuihxZAszPgHo8BZBjtW4PgOvs5AnqiEQ3FuOCScfhZA2ZBImfOmcRAf68L3UwTnZAT6v4oE2I0ifrHysIVWAWAm7ZBTuByKS2dZBKi6svzri4BMtZAlW4F0cB7Pj7JkqZAZCw0n0ZAFucI3CqKd9FgckJ
  ";
    //inicio logica productos
    public function aceiteGrudo(){
     return view('Productos.AceiteGrudo');
    }

    public function consultaDoc(){
      return view('colaboradores.consultardoc');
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
         session()->flash('alerta','la PQRS se envio con exito');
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
      return view('contacto.trabajeConNosotros');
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
          session()->flash('alertacontacto','Los datos se enviaron con exito');
          return redirect()->route('formContacto');
     
  }

  public function agronomico(){
    return view('colaboradores.agronomicos');
  }


  // logica para consumir la api de facebook

  public function redireccion(){
    return Socialite::driver('facebook')->redirect();
  }

  public function callbackfacebook(){
      $user = Socialite::driver('facebook')->user();
     
      $this->token_facebook = $user->token;
      return  redirect()->route('datos_face');
  }

  
  public function datos_face() {
    try {
        $response = Http::get("https://graph.facebook.com/v14.0/me/posts", [
            'access_token' => $this->token_facebook,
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
