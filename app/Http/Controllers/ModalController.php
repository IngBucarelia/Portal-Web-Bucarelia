<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Modal;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use RuntimeException;


class ModalController extends Controller
{
    // Método para mostrar el modal en la vista principal

    public function index()
    {
        $modales = Modal::latest()->get();
        return view('admin.modal.index', compact('modales'));
    }


    public function showModal()
    {
        return redirect()->route('ini');
    }

    private function validarModal(Request $request, bool $archivoObligatorio): array
    {
        return $request->validate([
            'titulo' => 'required|string|max:255',
            'texto' => 'nullable|string',
            'imagen' => [
                $archivoObligatorio ? 'required' : 'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,mp4,webm,mov',
                function (string $attribute, UploadedFile $file, \Closure $fail) {
                    $extension = strtolower($file->getClientOriginalExtension());
                    $esVideo = in_array($extension, ['mp4', 'webm', 'mov'], true);
                    $limite = ($esVideo ? 15 : 2) * 1024 * 1024;

                    if ($file->getSize() > $limite) {
                        $fail($esVideo
                            ? 'El video no debe superar los 15 MB.'
                            : 'La imagen no debe superar los 2 MB.');
                    }
                },
            ],
        ], [
            'imagen.required' => 'Debes seleccionar una imagen o un video.',
            'imagen.file' => 'El archivo seleccionado no es válido.',
            'imagen.mimes' => 'Selecciona una imagen JPG, PNG o GIF, o un video MP4, WEBM o MOV.',
        ]);
    }

    private function guardarArchivoModal(UploadedFile $file): string
    {
        $path = $file->store('modales', 'local');

        if (!is_string($path) || $path === '') {
            throw new RuntimeException('No fue posible guardar el archivo multimedia del modal.');
        }

        return $path;
    }

    private function eliminarArchivoModal(?string $path): void
    {
        if (!$path) {
            return;
        }

        Storage::disk('local')->delete($path);
        Storage::disk('public')->delete($path);
    }

    public function saveModal(Request $request)
    {
        $validado = $this->validarModal($request, true);
        $imagenPath = $this->guardarArchivoModal($request->file('imagen'));
        
        Modal::create([
            'titulo' => $validado['titulo'],
            'texto' => $validado['texto'] ?? null,
            'imagen' => $imagenPath,
        ]);

        return redirect()->route('modal.index')->with('alerta', 'Modal guardado correctamente');
    }

    public function create()
    {
        return view('admin.modal.modal-form');
        // Asegúrate de que la vista existe
    }

    public function destroy($id)
    {
        $modal = Modal::findOrFail($id);

        $this->eliminarArchivoModal($modal->imagen);

        $modal->delete();

        return redirect()->route('modal.index')->with('alerta', 'Modal eliminado correctamente.');
    }
    public function edit($id)
    {
        $modal = Modal::findOrFail($id);
        return view('admin.modal.modal-form', compact('modal'));
    }

    public function update(Request $request, $id)
    {
        $validado = $this->validarModal($request, false);
        $modal = Modal::findOrFail($id);

        if ($request->hasFile('imagen')) {
            $imagenPath = $this->guardarArchivoModal($request->file('imagen'));
            $this->eliminarArchivoModal($modal->imagen);
            $modal->imagen = $imagenPath;
        }

        $modal->titulo = $validado['titulo'];
        $modal->texto = $validado['texto'] ?? null;
        $modal->save();
    
        return redirect()->route('modal.index')->with('alerta', 'Modal actualizado correctamente');
    }
    


}
