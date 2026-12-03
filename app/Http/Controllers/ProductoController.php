<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    private function ensureCanManagePublicSite(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('sitio_publico.manage'), 403);
    }

    /**
     * Guarda una imagen de producto en public/storage/productos y retorna la ruta relativa.
     */
    private function storeProductImage(UploadedFile $file, string $slot): string
    {
        $dir = public_path('storage/productos');
        File::ensureDirectoryExists($dir);

        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $fileName = time() . '_' . $slot . '_' . $safeName;
        $file->move($dir, $fileName);

        return 'storage/productos/' . $fileName;
    }

    /**
     * Elimina del disco una imagen previa si existe dentro de storage/productos.
     */
    private function deleteProductImage(?string $storedPath): void
    {
        if (!$storedPath) {
            return;
        }

        $relativePath = 'storage/productos/' . basename($storedPath);
        $fullPath = public_path($relativePath);

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public function index()
    {
        $this->ensureCanManagePublicSite();

        $productos = Producto::orderBy('id')->get();

        return view('admin.productos.index', compact('productos'));
    }

    public function productolist()
    {
        $productos = Producto::orderBy('id')->get();

        return view('admin.productos.productslist', compact('productos'));
    }

    public function create()
    {
        $this->ensureCanManagePublicSite();

        return redirect()->route('productos.index');
    }

    public function store(Request $request)
    {
        $this->ensureCanManagePublicSite();

        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:5000',
            'imagen1' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'imagen2' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'imagen3' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'titulo.required' => 'El título del producto es obligatorio.',
            'descripcion.required' => 'La descripción del producto es obligatoria.',
            'imagen1.required' => 'La imagen principal es obligatoria.',
            'imagen2.required' => 'La imagen 2 es obligatoria.',
            'imagen3.required' => 'La imagen 3 es obligatoria.',
            '*.image' => 'Cada archivo debe ser una imagen válida (JPG, PNG o WebP).',
            '*.max' => 'Cada imagen no debe superar los 4 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('productos.index')
                ->withErrors($validator)
                ->withInput(array_merge($request->except(['imagen1', 'imagen2', 'imagen3']), ['_modal' => 'create']));
        }

        $imagenes = [];
        foreach (['imagen1', 'imagen2', 'imagen3'] as $slot) {
            $imagenes[$slot] = $this->storeProductImage($request->file($slot), $slot);
        }

        Producto::create([
            'titulo' => trim((string) $request->titulo),
            'descripcion' => trim((string) $request->descripcion),
            'imagen1' => $imagenes['imagen1'],
            'imagen2' => $imagenes['imagen2'],
            'imagen3' => $imagenes['imagen3'],
        ]);

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente.');
    }

    public function show(Producto $producto)
    {
        return redirect()->route('producto.detalle', $producto->id);
    }

    public function edit(Producto $producto)
    {
        $this->ensureCanManagePublicSite();

        return redirect()->route('productos.index');
    }

    public function update(Request $request, Producto $producto)
    {
        $this->ensureCanManagePublicSite();

        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:5000',
            'imagen1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'imagen2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'imagen3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'titulo.required' => 'El título del producto es obligatorio.',
            'descripcion.required' => 'La descripción del producto es obligatoria.',
            '*.image' => 'Cada archivo debe ser una imagen válida (JPG, PNG o WebP).',
            '*.max' => 'Cada imagen no debe superar los 4 MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('productos.index')
                ->withErrors($validator)
                ->withInput(array_merge(
                    $request->except(['imagen1', 'imagen2', 'imagen3']),
                    ['_modal' => 'edit', '_producto_id' => $producto->id]
                ));
        }

        $data = [
            'titulo' => trim((string) $request->titulo),
            'descripcion' => trim((string) $request->descripcion),
        ];

        foreach (['imagen1', 'imagen2', 'imagen3'] as $slot) {
            if ($request->hasFile($slot)) {
                $oldPath = $producto->{$slot};
                $data[$slot] = $this->storeProductImage($request->file($slot), $slot);
                $this->deleteProductImage($oldPath);
            }
        }

        $producto->update($data);

        return redirect()->route('productos.index')->with('success', "Producto \"{$producto->titulo}\" actualizado correctamente.");
    }

    public function destroy(Producto $producto)
    {
        $this->ensureCanManagePublicSite();

        $titulo = $producto->titulo;
        foreach (['imagen1', 'imagen2', 'imagen3'] as $slot) {
            $this->deleteProductImage($producto->{$slot});
        }
        $producto->delete();

        return redirect()->route('productos.index')->with('success', "Producto \"{$titulo}\" eliminado correctamente.");
    }

    public function detalle($id)
    {
        $producto = Producto::findOrFail($id);

        return view('admin.productos.producto-detalle', compact('producto'));
    }
}
