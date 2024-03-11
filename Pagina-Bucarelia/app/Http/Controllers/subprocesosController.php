<?php

namespace App\Http\Controllers;

use App\Http\Requests\validacionesFormularios;
use App\Mail\contactomail;
use App\Mail\pqrsmail;
use Exception;
use Illuminate\Support\Facades\Mail;

use Illuminate\Http\Request;

class subprocesosController extends Controller
{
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
     //dd($data->all());
         
          mail::to('ingdesarrollo@bucarelia.com.co')->send(new pqrsmail($data->all()));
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
  
     
}
