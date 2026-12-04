<?php

namespace App\Http\Controllers;

use App\Models\DocumentoPublico;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class DocumentoPublicoController extends Controller
{
    private function ensureCanManagePublicSite(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('sitio_publico.manage'), 403);
    }

    private function storePdf(UploadedFile $file): string
    {
        $dir = public_path('storage/documentos_publicos');
        File::ensureDirectoryExists($dir);

        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $fileName = time() . '_' . $safeName;
        $file->move($dir, $fileName);

        return 'storage/documentos_publicos/' . $fileName;
    }

    private function deletePdf(?string $storedPath): void
    {
        if (!$storedPath) {
            return;
        }

        $relativePath = 'storage/documentos_publicos/' . basename($storedPath);
        $fullPath = public_path($relativePath);

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public function index()
    {
        $this->ensureCanManagePublicSite();

        $documentos = DocumentoPublico::orderByDesc('id')->get();

        return view('admin.documentos_publicos.index', compact('documentos'));
    }

    public function create()
    {
        $this->ensureCanManagePublicSite();

        return redirect()->route('documentos_publicos.index');
    }

    public function store(Request $request)
    {
        $this->ensureCanManagePublicSite();

        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:5000',
            'archivo' => 'required|file|mimes:pdf|max:10240',
        ], [
            'titulo.required' => 'El título del documento es obligatorio.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',
            'descripcion.required' => 'La descripción del documento es obligatoria.',
            'archivo.required' => 'Debes seleccionar un archivo PDF.',
            'archivo.mimes' => 'El archivo debe estar en formato PDF.',
            'archivo.max' => 'El archivo PDF no debe superar los 10 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('documentos_publicos.index')
                ->withErrors($validator)
                ->withInput(array_merge($request->except('archivo'), ['_modal' => 'create']));
        }

        $ruta = $this->storePdf($request->file('archivo'));

        DocumentoPublico::create([
            'titulo' => trim((string) $request->titulo),
            'descripcion' => trim((string) $request->descripcion),
            'archivo' => $ruta,
        ]);

        return redirect()->route('documentos_publicos.index')->with('success', 'Documento agregado correctamente.');
    }

    public function edit($id)
    {
        $this->ensureCanManagePublicSite();

        return redirect()->route('documentos_publicos.index');
    }

    public function update(Request $request, $id)
    {
        $this->ensureCanManagePublicSite();

        $documento = DocumentoPublico::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:5000',
            'archivo' => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'titulo.required' => 'El título del documento es obligatorio.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',
            'descripcion.required' => 'La descripción del documento es obligatoria.',
            'archivo.mimes' => 'El archivo debe estar en formato PDF.',
            'archivo.max' => 'El archivo PDF no debe superar los 10 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('documentos_publicos.index')
                ->withErrors($validator)
                ->withInput(array_merge(
                    $request->except('archivo'),
                    ['_modal' => 'edit', '_doc_id' => $documento->id]
                ));
        }

        $oldPath = $documento->archivo;
        $newPath = null;

        if ($request->hasFile('archivo')) {
            $newPath = $this->storePdf($request->file('archivo'));
            $documento->archivo = $newPath;
        }

        $documento->titulo = trim((string) $request->titulo);
        $documento->descripcion = trim((string) $request->descripcion);
        $documento->save();

        if ($newPath !== null && $oldPath) {
            $this->deletePdf($oldPath);
        }

        return redirect()->route('documentos_publicos.index')->with('success', "Documento \"{$documento->titulo}\" actualizado correctamente.");
    }

    public function destroy($id)
    {
        $this->ensureCanManagePublicSite();

        $documento = DocumentoPublico::findOrFail($id);
        $titulo = $documento->titulo;
        $archivo = $documento->archivo;

        $documento->delete();
        $this->deletePdf($archivo);

        return redirect()->route('documentos_publicos.index')->with('success', "Documento \"{$titulo}\" eliminado correctamente.");
    }

    public function mostrarDocumentos()
    {
        $documentos = DocumentoPublico::orderByDesc('id')->get();

        return view('contacto.docPublicos', compact('documentos'));
    }
}
