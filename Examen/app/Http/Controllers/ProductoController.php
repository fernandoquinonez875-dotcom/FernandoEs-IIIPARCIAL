<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:20', 'unique:producto,codigo'],
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $producto = new Producto();
        $producto->codigo = $datos['codigo'];
        $producto->nombre = $datos['nombre'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];
        $producto->save();

        return response()->json($producto, 201);
    }

    public function update(Request $request, int $id)
    {
        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:20', 'unique:producto,codigo,' . $producto->id],
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $producto->codigo = $datos['codigo'];
        $producto->nombre = $datos['nombre'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];
        $producto->save();

        return response()->json($producto, 200);
    }

    public function destroy(int $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return response()->json([
            'mensaje' => 'Producto eliminado correctamente',
        ], 200);
    }

    public function index()
    {
        $producto = Producto::orderBy('id')->get();

        return response()->json($producto, 200);
    }

    public function show(int $id)
    {
        $producto = Producto::findOrFail($id);

        return response()->json($producto, 200);
    }
}
