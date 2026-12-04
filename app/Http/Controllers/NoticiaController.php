<?php

namespace App\Http\Controllers;

use App\Models\Noticias;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class NoticiaController extends Controller
{
    private function ensureCanManagePublicSite(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('sitio_publico.manage'), 403);
    }

    /**
     * Guarda hasta 5 imágenes en public/storage/img_noticias y devuelve sus rutas relativas.
     *
     * @param  array<int, UploadedFile>  $files
     * @return array<int, string>
     */
    private function storeImages(array $files): array
    {
        $dir = public_path('storage/img_noticias');
        File::ensureDirectoryExists($dir);

        $paths = [];
        foreach ($files as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }
            $ext = $file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg';
            $name = 'noticia_' . time() . '_' . uniqid() . '.' . strtolower($ext);
            $file->move($dir, $name);
            $paths[] = 'img_noticias/' . $name;
        }

        return $paths;
    }

    /**
     * Elimina archivos existentes en public/storage/img_noticias de forma segura.
     *
     * @param  array<int, string>  $relativePaths
     */
    private function deleteImages(array $relativePaths): void
    {
        foreach ($relativePaths as $path) {
            if (!$path) {
                continue;
            }
            $fullPath = public_path('storage/' . ltrim($path, '/'));
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    public function index(Request $request)
    {
        $this->ensureCanManagePublicSite();

        $query = Noticias::query();

        $search = trim((string) $request->input('search', ''));
        $anio = $request->input('anio');
        $mes = $request->input('mes');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%")
                    ->orWhere('texto_noticia', 'like', "%{$search}%");
            });
        }

        if (is_numeric($anio) && (int) $anio >= 2000 && (int) $anio <= 2100) {
            $anio = (int) $anio;
            $query->whereYear('created_at', $anio);
        } else {
            $anio = null;
        }

        if (is_numeric($mes) && (int) $mes >= 1 && (int) $mes <= 12) {
            $mes = (int) $mes;
            $query->whereMonth('created_at', $mes);
        } else {
            $mes = null;
        }

        $noticias = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalNoticias = Noticias::count();

        $aniosDisponibles = Noticias::selectRaw('YEAR(created_at) as anio')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('anio')
            ->pluck('anio')
            ->map(fn ($y) => (int) $y)
            ->filter(fn ($y) => $y > 0)
            ->values()
            ->all();

        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];

        return view('admin.noticias.index', compact(
            'noticias',
            'totalNoticias',
            'search',
            'anio',
            'mes',
            'aniosDisponibles',
            'meses'
        ));
    }

    public function store(Request $request)
    {
        $this->ensureCanManagePublicSite();

        $validator = Validator::make($request->all(), [
            'titulo_noticia' => 'required|string|max:180',
            'descripcion' => 'required|string|max:255',
            'foto_noticia' => 'required|array|min:1|max:5',
            'foto_noticia.*' => 'image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'text_noticia' => 'required|string|max:10000',
        ], [
            'titulo_noticia.required' => 'El título de la noticia es obligatorio.',
            'titulo_noticia.max' => 'El título no puede superar los 180 caracteres.',
            'descripcion.required' => 'La descripción breve es obligatoria.',
            'descripcion.max' => 'La descripción breve no puede superar los 255 caracteres.',
            'foto_noticia.required' => 'Debes seleccionar al menos una imagen.',
            'foto_noticia.max' => 'Solo puedes cargar máximo 5 imágenes por noticia.',
            'foto_noticia.*.image' => 'Cada archivo debe ser una imagen válida (JPG, PNG, WebP o GIF).',
            'foto_noticia.*.max' => 'Cada imagen no debe superar los 4 MB.',
            'text_noticia.required' => 'El contenido de la noticia es obligatorio.',
            'text_noticia.max' => 'El contenido no puede superar los 10.000 caracteres.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.noticias.index')
                ->withErrors($validator)
                ->withInput(array_merge($request->except('foto_noticia'), ['_modal' => 'create']));
        }

        $rutasImagenes = [];
        try {
            $files = $request->file('foto_noticia', []);
            $rutasImagenes = $this->storeImages(is_array($files) ? $files : [$files]);

            Noticias::create([
                'titulo' => trim((string) $request->titulo_noticia),
                'descripcion' => trim((string) $request->descripcion),
                'foto_noticia' => json_encode($rutasImagenes),
                'texto_noticia' => trim((string) $request->text_noticia),
                'creado_por' => Auth::user()->email,
                'Estado' => 1,
            ]);

            return redirect()->route('admin.noticias.index')->with('success', 'Noticia publicada correctamente.');
        } catch (\Throwable $e) {
            $this->deleteImages($rutasImagenes);

            return redirect()->route('admin.noticias.index')
                ->withInput(array_merge($request->except('foto_noticia'), ['_modal' => 'create']))
                ->with('error', 'No se pudo guardar la noticia: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Noticias $noticia)
    {
        $this->ensureCanManagePublicSite();

        $validator = Validator::make($request->all(), [
            'titulo_noticia' => 'required|string|max:180',
            'descripcion' => 'required|string|max:255',
            'foto_noticia' => 'nullable|array|max:5',
            'foto_noticia.*' => 'image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'text_noticia' => 'required|string|max:10000',
        ], [
            'titulo_noticia.required' => 'El título de la noticia es obligatorio.',
            'titulo_noticia.max' => 'El título no puede superar los 180 caracteres.',
            'descripcion.required' => 'La descripción breve es obligatoria.',
            'descripcion.max' => 'La descripción breve no puede superar los 255 caracteres.',
            'foto_noticia.max' => 'Solo puedes cargar máximo 5 imágenes por noticia.',
            'foto_noticia.*.image' => 'Cada archivo debe ser una imagen válida (JPG, PNG, WebP o GIF).',
            'foto_noticia.*.max' => 'Cada imagen no debe superar los 4 MB.',
            'text_noticia.required' => 'El contenido de la noticia es obligatorio.',
            'text_noticia.max' => 'El contenido no puede superar los 10.000 caracteres.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.noticias.index')
                ->withErrors($validator)
                ->withInput(array_merge(
                    $request->except('foto_noticia'),
                    ['_modal' => 'edit', '_noticia_id' => $noticia->id]
                ));
        }

        $nuevasImagenes = [];
        try {
            $imagenesPrevias = $noticia->imagenesLista();

            if ($request->hasFile('foto_noticia')) {
                $files = $request->file('foto_noticia', []);
                $nuevasImagenes = $this->storeImages(is_array($files) ? $files : [$files]);
                $fotoJson = json_encode($nuevasImagenes);
            } else {
                $fotoJson = $noticia->foto_noticia ?: json_encode($imagenesPrevias);
            }

            $noticia->update([
                'titulo' => trim((string) $request->titulo_noticia),
                'descripcion' => trim((string) $request->descripcion),
                'foto_noticia' => $fotoJson,
                'texto_noticia' => trim((string) $request->text_noticia),
                'creado_por' => Auth::user()->email,
            ]);

            if (!empty($nuevasImagenes) && !empty($imagenesPrevias)) {
                $this->deleteImages($imagenesPrevias);
            }

            return redirect()->route('admin.noticias.index')->with('success', "Noticia \"{$noticia->titulo}\" actualizada correctamente.");
        } catch (\Throwable $e) {
            $this->deleteImages($nuevasImagenes);

            return redirect()->route('admin.noticias.index')
                ->with('error', 'No se pudo actualizar la noticia: ' . $e->getMessage());
        }
    }

    public function destroy(Noticias $noticia)
    {
        $this->ensureCanManagePublicSite();

        $titulo = $noticia->titulo;
        $imagenes = $noticia->imagenesLista();
        $noticia->delete();
        $this->deleteImages($imagenes);

        return redirect()->route('admin.noticias.index')->with('success', "Noticia \"{$titulo}\" eliminada correctamente.");
    }
}
