<?php

namespace App\Http\Controllers;

use App\Models\DocumentoSGC;
use App\Models\Proceso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentoSGCController extends Controller
{
    private function ensureCanManage(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('sgc.manage'), 403);
    }

    private function puedeVerDocumento(User $user, DocumentoSGC $documento): bool
    {
        if ($user->tienePermiso('sgc.manage')) {
            return true;
        }

        if (!$user->tienePermiso('sgc.view')) {
            return false;
        }

        return (bool) $documento->activo && (
            (bool) $documento->transversal
            || $documento->proceso?->usuarios()->whereKey($user->getKey())->exists()
        );
    }

    public function index()
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless(
            $user->tienePermiso('sgc.manage') || $user->tienePermiso('sgc.view'),
            403
        );

        $query = DocumentoSGC::with('proceso')->orderBy('titulo');

        if (!$user->tienePermiso('sgc.manage')) {
            $query->where('activo', true)
                ->where(function ($visibilityQuery) use ($user) {
                    $visibilityQuery->where('transversal', true)
                        ->orWhereHas('proceso.usuarios', function ($userQuery) use ($user) {
                            $userQuery->whereKey($user->getKey());
                        });
                });
        }

        $documentos = $query->get();
        $procesos = $user->tienePermiso('sgc.manage')
            ? Proceso::orderBy('nombre')->get()
            : collect();

        return view('sgc.index', compact('documentos', 'procesos'));
    }

    public function store(Request $request)
    {
        $this->ensureCanManage();

        $transversal = $request->boolean('transversal');
        $data = $request->validate([
            'codigo' => 'required|string|max:255',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'proceso_id' => [
                Rule::requiredIf(!$transversal),
                'nullable',
                'integer',
                Rule::exists('procesos', 'id'),
            ],
            'transversal' => 'required|boolean',
            'archivo' => 'required|file|mimes:pdf',
        ]);

        $archivo = $data['archivo'];
        $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
        $rutaDestino = public_path('storage/documentos');
        $archivo->move($rutaDestino, $nombreArchivo);

        $data['archivo'] = 'documentos/' . $nombreArchivo;
        $data['transversal'] = $transversal;
        $data['proceso_id'] = $transversal ? null : $data['proceso_id'];
        $data['activo'] = true;

        DocumentoSGC::create($data);

        return redirect()
            ->route('sgc.documentos.index')
            ->with('success', 'Documento cargado correctamente.');
    }

    public function edit(DocumentoSGC $documento)
    {
        $this->ensureCanManage();

        $procesos = Proceso::orderBy('nombre')->get();

        return view('sgc.documentos.edit', compact(
            'documento',
            'procesos'
        ));
    }

    public function update(Request $request, DocumentoSGC $documento)
    {
        $this->ensureCanManage();

        $transversal = $request->boolean('transversal');
        $data = $request->validate([
            'codigo' => 'required|string|max:255',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'proceso_id' => [
                Rule::requiredIf(!$transversal),
                'nullable',
                'integer',
                Rule::exists('procesos', 'id'),
            ],
            'transversal' => 'required|boolean',
            'archivo' => 'nullable|file|mimes:pdf',
        ]);

        if($request->hasFile('archivo')){

            $rutaAnterior = public_path('storage/' . $documento->archivo);

            if (file_exists($rutaAnterior)) {
                unlink($rutaAnterior);
            }

            $archivo = $request->file('archivo');

            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();

            $rutaDestino = public_path('storage/documentos');

            $archivo->move($rutaDestino, $nombreArchivo);

            $data['archivo'] = 'documentos/' . $nombreArchivo;
        }

        $data['transversal'] = $transversal;
        $data['proceso_id'] = $transversal ? null : $data['proceso_id'];

        $documento->update($data);

        return redirect()
            ->route('sgc.documentos.index')
            ->with('success', 'Documento actualizado correctamente.');
    }

    public function destroy(DocumentoSGC $documento)
    {
        $this->ensureCanManage();

        Storage::disk('public')->delete($documento->archivo);
        $documento->delete();

        return redirect()
            ->route('sgc.documentos.index')
            ->with('success', 'Documento eliminado correctamente.');
    }

    public function descargar(DocumentoSGC $documento)
    {
        $user = auth()->user();
        abort_unless($user && $this->puedeVerDocumento($user, $documento), 403);

        $ruta = public_path('storage/' . $documento->archivo);
        abort_if(!file_exists($ruta), 404);

        $documento->descargas()->create([
            'user_id' => auth()->id()
        ]);

        return response()->download($ruta, $documento->codigo . '.pdf');
    }
}