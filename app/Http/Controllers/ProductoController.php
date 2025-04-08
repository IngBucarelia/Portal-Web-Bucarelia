<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $productos = Producto::all();
    return view('admin.productos.index', compact('productos'));

}

public function productolist()
{
    $productos = Producto::all(); // O usa ->orderBy('id', 'desc') para ordenarlos
    return view('admin.productos.productslist', compact('productos'));
}


public function create()
{
    return view('admin.productos.create');
}

public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required|string',
        'descripcion' => 'required|string',
        'imagen1' => 'required|image|mimes:jpg,jpeg,png',
        'imagen2' => 'required|image|mimes:jpg,jpeg,png',
        'imagen3' => 'required|image|mimes:jpg,jpeg,png',
    ]);

    // Guardar imágenes en public/storage/productos con nombres únicos
    $imagenes = [];
    foreach (['imagen1', 'imagen2', 'imagen3'] as $img) {
        $archivoNombre = time() . '_' . $request->file($img)->getClientOriginalName();
        $request->file($img)->move(public_path('storage/productos'), $archivoNombre);
        $imagenes[$img] = 'storage/productos/' . $archivoNombre; // Ruta accesible con asset()
    }

    // Crear el producto en la base de datos
    Producto::create([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'imagen1' => $imagenes['imagen1'],
        'imagen2' => $imagenes['imagen2'],
        'imagen3' => $imagenes['imagen3'],
    ]);

    return redirect()->route('productos.index')->with('alerta', 'Producto agregado correctamente.');

}


public function edit(Producto $producto)
{
    return view('admin.productos.edit', compact('producto'));
}

public function update(Request $request, Producto $producto)
{
    $data = $request->validate([
        'titulo' => 'required',
        'descripcion' => 'required',
        'imagen1' => 'nullable|image',
        'imagen2' => 'nullable|image',
        'imagen3' => 'nullable|image',
    ]);

    foreach (['imagen1', 'imagen2', 'imagen3'] as $img) {
        if ($request->hasFile($img)) {
            $data[$img] = $request->file($img)->move(public_path('storage/productos'), $request->file($img)->getClientOriginalName());
        }
    }

    $producto->update($data);
    return redirect()->route('productos.index')->with('alerta', 'Producto actualizado');

}

public function destroy(Producto $producto)
{
    $producto->delete();
    return redirect()->route('productos.index')->with('alerta', 'Producto eliminado');
    
}

public function detalle($id) {
    $producto = Producto::findOrFail($id);
    return view('admin.productos.producto-detalle', compact('producto'));
}


}
