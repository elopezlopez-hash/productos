<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use Illuminate\Http\Request;


class InventarioController extends Controller
{
    // Inventario completo
    public function index()
    {
        $inventario = Producto::select('id_producto', 'nombre', 'cantidad', 'stock_minimo')->get();

        if ($inventario->isEmpty()) {
            return response()->json([
                'mensaje' => 'No hay productos registrados en el inventario.'
            ], 200);
        }

        return response()->json([
            'mensaje' => 'Inventario de productos del almacén:',
            'inventario' => $inventario
        ], 200);
    }

    // Productos con stock bajo
    public function bajoStock()
    {
        $bajos = Producto::whereColumn('cantidad', '<=', 'stock_minimo')->get();

        if ($bajos->isEmpty()) {
            return response()->json(['mensaje' => 'No hay productos con STOCK BAJO.']);
        }

        return response()->json([
            'mensaje' => 'Productos con stock bajo:',
            'data' => $bajos
        ]);
    }

    // Actualizar manualmente la cantidad de un producto
    public function actualizarCantidad(Request $request, $id)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:0'
        ]);

        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['mensaje' => 'El producto no existe.'], 404);
        }

        $producto->cantidad = $request->cantidad;
        $producto->ultima_actualizacion = now();
        $producto->save();

        return response()->json([
            'mensaje' => 'Cantidad actualizada correctamente.',
            'data' => $producto
        ]);
    }

    // Acción según Tipo de Movimiento
public function movimiento(Request $request, $id)
{
    $request->validate([
        'tipo' => 'required|in:venta,compra,devolucion',
        'cantidad' => 'required|integer|min:1',
        'descripcion' => 'nullable|string'
    ]);

    $producto = Producto::find($id);
    if (!$producto) {
        return response()->json(['mensaje' => 'Producto no encontrado.'], 404);
    }

    $cantidad = $request->cantidad;
    $tipo = $request->tipo;

    // Actualización del inventario
    switch ($tipo) {
        case 'venta':
            if ($producto->cantidad < $cantidad) {
                return response()->json(['mensaje' => 'Stock insuficiente para realizar la venta.'], 400);
            }
            $producto->cantidad -= $cantidad;
            break;

        case 'compra':
        case 'devolucion':
            $producto->cantidad += $cantidad;
            break;
    }

    $producto->ultima_actualizacion = now();
    $producto->save();

    // Registro de movimiento en la tabla
    MovimientoInventario::create([
        'id_producto'  => $producto->id_producto,
        'tipo'         => $tipo, 
        'cantidad'     => $cantidad,
        'descripcion'  => $request->descripcion ?? ucfirst($tipo) . ' registrada automáticamente.',
        'fecha'        => now()
    ]);

    return response()->json([
        'mensaje'  => 'Movimiento registrado correctamente.',
        'producto' => $producto
    ]);
}

    // Ver  los movimientos de un producto
    public function movimientosPorProducto($id)
    {
        $producto = Producto::find($id);
        if (!$producto) {
            return response()->json(['mensaje' => 'Producto no encontrado.'], 404);
        }

        $movimientos = MovimientoInventario::where('id_producto', $id)->orderBy('fecha', 'desc')->get();

        return response()->json([
            'producto' => $producto->nombre,
            'movimientos' => $movimientos
        ]);
    }
}
