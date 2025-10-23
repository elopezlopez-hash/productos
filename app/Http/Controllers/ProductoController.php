<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\MovimientoInventario;

class ProductoController extends Controller
{
    // Mostrar todos los productos
    public function index()
    {
        return response()->json(Producto::all());
    }

    // Crear producto
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'precio_venta' => 'required|numeric',
            'precio_compra' => 'required|numeric',
            'cantidad' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0'
        ]);

        $producto = Producto::create($request->all());

        return response()->json([
            'estado' => 'éxito',
            'mensaje' => 'Has creado un producto correctamente.',
            'producto_creado' => $producto
        ], 201);
    }

    // Mostrar un producto por id
    public function show($id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['mensaje' => 'El producto no existe en la base de datos.'], 404);
        }
        return response()->json($producto);
    }

    // Actualizar producto
    public function update(Request $request, $id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['mensaje' => 'El producto no existe en la base de datos.'], 404);
        }

        // Validar los campos
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'precio_venta' => 'required|numeric',
            'precio_compra' => 'required|numeric',
            'cantidad' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0'
        ]);

        // Actualizar los datos
        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio_venta' => $request->precio_venta,
            'precio_compra' => $request->precio_compra,
            'cantidad' => $request->cantidad,
            'stock_minimo' => $request->stock_minimo
        ]);

        return response()->json([
            'estado' => 'éxito',
            'mensaje' => 'Producto actualizado correctamente.',
            'producto_actualizado' => $producto
        ]);
    }

    // Eliminar producto
    public function destroy($id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['mensaje' => ' El producto no existe en la base de datos.'], 404);
        }

        $producto->delete();
        return response()->json([
            'estado' => 'éxito',
            'mensaje' => 'Has eliminado este producto correctamente.'
        ]);
    }
}