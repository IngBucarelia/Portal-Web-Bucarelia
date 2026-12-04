<?php

namespace App\Http\Controllers;

use App\Models\Postulacion;
use App\Models\Vacante;
use Illuminate\Http\Request;

class PostulacionAdminController extends Controller
{
    private const ESTADOS = [
        'pendiente',
        'en_revision',
        'en_proceso',
        'finalista',
        'aceptado',
        'rechazado',
        'Vacante Cubierta',
    ];

    public function index(Request $request)
    {
        abort_unless((bool) auth()->user()?->tienePermiso('vacantes.manage'), 403);

        $validated = $request->validate([
            'estado' => ['nullable', 'string', 'in:' . implode(',', self::ESTADOS)],
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:desde'],
            'search' => ['nullable', 'string', 'max:255'],
        ], [
            'estado.in' => 'El estado seleccionado no es válido.',
            'desde.date_format' => 'La fecha inicial no tiene un formato válido.',
            'hasta.date_format' => 'La fecha final no tiene un formato válido.',
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
        ]);

        $query = Postulacion::with('vacante');

        if (!empty($validated['estado'])) {
            $query->where('estado', $validated['estado']);
        }

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);
            $query->where(function ($builder) use ($search) {
                $builder->where('nombre', 'like', '%' . $search . '%')
                    ->orWhere('documento', 'like', '%' . $search . '%');
            });
        }

        if (!empty($validated['desde'])) {
            $query->whereDate('created_at', '>=', $validated['desde']);
        }

        if (!empty($validated['hasta'])) {
            $query->whereDate('created_at', '<=', $validated['hasta']);
        }

        $postulaciones = $query->latest()->paginate(15)->withQueryString();

        return view('postulaciones.index', [
            'postulaciones' => $postulaciones,
            'estados' => self::ESTADOS,
            'filtros' => $validated,
        ]);
    }

   public function porVacante($vacanteId)
    {
        $vacante = \App\Models\Vacante::with(['postulaciones'])->findOrFail($vacanteId);

        return view('postulaciones.lista', compact('vacante'));
    }

   public function postulacionesModal(Request $request, Vacante $vacante)
   {
       abort_unless((bool) auth()->user()?->tienePermiso('vacantes.manage'), 403);

       $validated = $request->validate([
           'page' => ['nullable', 'integer', 'min:1'],
           'search' => ['nullable', 'string', 'max:255'],
       ]);

       $query = $vacante->postulaciones();
       $search = trim((string) ($validated['search'] ?? ''));

       if ($search !== '') {
           $query->where(function ($builder) use ($search) {
               $builder->where('nombre', 'like', '%' . $search . '%')
                   ->orWhere('documento', 'like', '%' . $search . '%')
                   ->orWhere('email', 'like', '%' . $search . '%');
           });
       }

       $postulaciones = $query->latest()->paginate(8);
       $estadoLabels = [
           'pendiente' => 'Pendiente',
           'en_revision' => 'En revisión',
           'en_proceso' => 'En proceso',
           'finalista' => 'Finalista',
           'aceptado' => 'Aceptado',
           'rechazado' => 'Rechazado',
           'Vacante Cubierta' => 'Vacante cubierta',
       ];

       return response()->json([
           'vacante' => $vacante->titulo,
           'postulaciones' => $postulaciones->getCollection()->map(function (Postulacion $postulacion) use ($estadoLabels) {
               $estado = (string) $postulacion->estado;

               return [
                   'nombre' => $postulacion->nombre,
                   'documento' => $postulacion->documento,
                   'email' => $postulacion->email,
                   'estado' => $estadoLabels[$estado] ?? ucfirst(str_replace('_', ' ', $estado)),
                   'estado_clase' => match ($estado) {
                       'pendiente' => 'pending',
                       'en_revision' => 'review',
                       'en_proceso' => 'process',
                       'finalista' => 'finalist',
                       'aceptado' => 'accepted',
                       'rechazado' => 'rejected',
                       'Vacante Cubierta' => 'covered',
                       default => 'other',
                   },
                   'recibida' => $postulacion->created_at?->format('d/m/Y'),
                   'url' => route('post.show', $postulacion),
               ];
           })->values(),
           'pagination' => [
               'current_page' => $postulaciones->currentPage(),
               'last_page' => $postulaciones->lastPage(),
               'total' => $postulaciones->total(),
               'from' => $postulaciones->firstItem(),
               'to' => $postulaciones->lastItem(),
           ],
       ]);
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
    private function redirigirPorEstado(Request $request, string $estado)
    {
        return redirect()->route('postulaciones.index', array_merge(
            $request->query(),
            ['estado' => $estado]
        ));
    }

    public function pendientes(Request $request)
    {
        return $this->redirigirPorEstado($request, 'pendiente');
    }

    public function revision(Request $request)
    {
        return $this->redirigirPorEstado($request, 'en_revision');
    }

    public function proceso(Request $request)
    {
        return $this->redirigirPorEstado($request, 'en_proceso');
    }

    public function finalistas(Request $request)
    {
        return $this->redirigirPorEstado($request, 'finalista');
    }

    public function aceptados(Request $request)
    {
        return $this->redirigirPorEstado($request, 'aceptado');
    }

    public function rechazados(Request $request)
    {
        return $this->redirigirPorEstado($request, 'rechazado');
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