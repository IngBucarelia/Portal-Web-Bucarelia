<?php

namespace App\Http\Controllers;

use App\Models\DocumentoSGC;
use App\Models\Proceso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DocumentoSGCController extends Controller
{
    private function ensureCanManage(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('sgc.manage'), 403);
    }

    private function ensureIsAdmin(): void
    {
        abort_unless((bool) auth()->user()?->isAdmin(), 403);
    }

    private function storeUploadedDocument(UploadedFile $archivo): string
    {
        $extension = preg_replace('/[^A-Za-z0-9]/', '', $archivo->getClientOriginalExtension()) ?? '';
        $nombreArchivo = (string) Str::uuid() . ($extension !== '' ? '.' . $extension : '');
        $ruta = $archivo->storeAs('sgc-private', $nombreArchivo, 'sgc_private');

        if (!is_string($ruta) || $ruta === '') {
            throw new \RuntimeException('No fue posible guardar el archivo del documento SGC.');
        }

        return $ruta;
    }

    private function storedDocumentPath(string $ruta): string
    {
        if (Str::startsWith($ruta, 'sgc-private/')) {
            return Storage::disk('sgc_private')->path($ruta);
        }

        return Storage::disk('public')->path($ruta);
    }

    private function deleteStoredDocument(string $ruta): void
    {
        if (Str::startsWith($ruta, 'sgc-private/')) {
            Storage::disk('sgc_private')->delete($ruta);
            return;
        }

        Storage::disk('public')->delete($ruta);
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
            'archivo' => 'required|file|max:204800',
        ], [
            'archivo.max' => 'El archivo no puede superar los 200 MB.',
        ]);

        $archivo = $data['archivo'];
        $data['archivo'] = $this->storeUploadedDocument($archivo);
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
        $this->ensureIsAdmin();

        $procesos = Proceso::orderBy('nombre')->get();

        return view('sgc.documentos.edit', compact(
            'documento',
            'procesos'
        ));
    }

    public function update(Request $request, DocumentoSGC $documento)
    {
        $this->ensureIsAdmin();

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
            'archivo' => 'nullable|file|max:204800',
        ], [
            'archivo.max' => 'El archivo no puede superar los 200 MB.',
        ]);

        $rutaAnterior = null;
        if ($request->hasFile('archivo')) {
            $rutaAnterior = $documento->archivo;
            $data['archivo'] = $this->storeUploadedDocument($data['archivo']);
        }

        $data['transversal'] = $transversal;
        $data['proceso_id'] = $transversal ? null : $data['proceso_id'];

        $documento->update($data);
        if ($rutaAnterior !== null) {
            $this->deleteStoredDocument($rutaAnterior);
        }

        return redirect()
            ->route('sgc.documentos.index')
            ->with('success', 'Documento actualizado correctamente.');
    }

    public function destroy(DocumentoSGC $documento)
    {
        $this->ensureIsAdmin();

        $this->deleteStoredDocument($documento->archivo);
        $documento->delete();

        return redirect()
            ->route('sgc.documentos.index')
            ->with('success', 'Documento eliminado correctamente.');
    }

    public function descargar(DocumentoSGC $documento)
    {
        $user = auth()->user();
        abort_unless($user && $this->puedeVerDocumento($user, $documento), 403);

        $ruta = $this->storedDocumentPath($documento->archivo);
        abort_if(!is_file($ruta), 404);

        $documento->descargas()->create([
            'user_id' => auth()->id()
        ]);

        $extension = preg_replace('/[^A-Za-z0-9]/', '', pathinfo($documento->archivo, PATHINFO_EXTENSION)) ?? '';
        $codigo = preg_replace('/[^A-Za-z0-9._-]+/', '_', $documento->codigo) ?: 'documento';
        $nombreDescarga = $codigo . ($extension !== '' ? '.' . $extension : '');

        return response()->download($ruta, $nombreDescarga);
    }
}