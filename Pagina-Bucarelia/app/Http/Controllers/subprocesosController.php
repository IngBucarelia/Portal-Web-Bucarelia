<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class subprocesosController extends Controller
{
    //inicio logica productos
    public function aceiteGrudo(){
     return view('Productos.AceiteGrudo');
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
}
