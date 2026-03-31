<?php

namespace App\Http\Controllers;

use App\Models\Postulacion;
use Illuminate\Http\Request;

class PostulacionAdminController extends Controller
{
   public function porVacante($vacanteId)
    {
        $vacante = \App\Models\Vacante::with(['postulaciones'])->findOrFail($vacanteId);

        return view('postulaciones.lista', compact('vacante'));
    }

    public function enRevision()
    {
        $postulaciones = Postulacion::where('estado','en_revision')->get();
        return view('postulaciones.en_revision', compact('postulaciones'));
    }

    public function enProceso()
    {
        $postulaciones = Postulacion::where('estado','en_proceso')->get();
        return view('postulaciones.en_proceso', compact('postulaciones'));
    }

    

    // ===== CAMBIOS DE ESTADO =====

    public function pasarProceso(Postulacion $postulacion)
    {
        $postulacion->update(['estado'=>'en_proceso']);
        return back();
    }

    public function pasarFinalista(Postulacion $postulacion)
    {
        $postulacion->update(['estado'=>'finalista']);
        return back();
    }

    public function aceptar(Postulacion $postulacion)
    {
        $postulacion->update(['estado'=>'aceptado']);
        return back();
    }

    public function rechazar(Postulacion $postulacion)
    {
        $postulacion->update(['estado'=>'rechazado']);
        return back();
    }

    //----------------------------------------------

    public function dashboard()
    {
        $data = [
            'pendiente' => Postulacion::where('estado','pendiente')->count(),
            'revision' => Postulacion::where('estado','en_revision')->count(),
            'proceso' => Postulacion::where('estado','en_proceso')->count(),
            'finalista' => Postulacion::where('estado','finalista')->count(),
            'aceptado' => Postulacion::where('estado','aceptado')->count(),
            'rechazado' => Postulacion::where('estado','rechazado')->count(),
        ];

        return view('postulaciones.dashboard', compact('data'));
    }

    // ================= LISTAS =================
    private function filtrar($estado, Request $request)
    {
        $query = Postulacion::with('vacante');

        $query->where('estado', $estado);

        // 🔎 BUSCADOR
        if($request->search){
            $query->where(function($q) use ($request){
                $q->where('nombre','like','%'.$request->search.'%')
                  ->orWhere('documento','like','%'.$request->search.'%')
                  ->orWhere('email','like','%'.$request->search.'%');
            });
        }

        // 🎯 FILTRO POR VACANTE
        if($request->vacante){
            $query->where('vacante_id',$request->vacante);
        }

        // 📅 FILTRO POR FECHA
        if($request->desde){
            $query->whereDate('created_at','>=',$request->desde);
        }

        if($request->hasta){
            $query->whereDate('created_at','<=',$request->hasta);
        }

        return $query->latest()->get();
    }

    public function pendientes(Request $request){
        $postulaciones = $this->filtrar('pendiente', $request);
        return view('postulaciones.index', compact('postulaciones'))->with('estado','Pendientes');
    }

    public function revision(Request $request){
        $postulaciones = $this->filtrar('en_revision', $request);
        return view('postulaciones.index', compact('postulaciones'))->with('estado','En Revisión');
    }

    public function proceso(Request $request){
        $postulaciones = $this->filtrar('en_proceso', $request);
        return view('postulaciones.index', compact('postulaciones'))->with('estado','En Proceso');
    }

    public function finalistas(Request $request){
        $postulaciones = $this->filtrar('finalista', $request);
        return view('postulaciones.index', compact('postulaciones'))->with('estado','Finalistas');
    }

    public function aceptados(Request $request){
        $postulaciones = $this->filtrar('aceptado', $request);
        return view('postulaciones.index', compact('postulaciones'))->with('estado','Aceptados');
    }

    public function rechazados(Request $request){
        $postulaciones = $this->filtrar('rechazado', $request);
        return view('postulaciones.index', compact('postulaciones'))->with('estado','Rechazados');
    }

    // ================= DETALLE =================
   public function show($id)
    {
        $postulacion = \App\Models\Postulacion::with('vacante')->findOrFail($id);

        return view('postulaciones.show', compact('postulacion'));
    }
    
    // ================= CAMBIO DE ESTADO =================
    public function cambiarEstado(Request $request, Postulacion $postulacion)
    {
        $postulacion->update([
            'estado' => $request->estado
        ]);

        return back()->with('success','Estado actualizado');
    }
}