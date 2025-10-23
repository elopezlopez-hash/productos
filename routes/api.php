<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InventarioController;

Route::apiResource('productos', ProductoController::class);
Route::get('inventario', [InventarioController::class, 'index']); // Ver inventario completo
Route::get('inventario/bajo-stock', [InventarioController::class, 'bajoStock']); // Ver productos con bajo stock
Route::put('inventario/{id}', [InventarioController::class, 'actualizarCantidad']); // Actualizar cantidad manualmente
Route::post('inventario/{id}/movimiento', [InventarioController::class, 'movimiento']); // Sumar/restar inventario
Route::get('inventario/{id}/movimientos', [InventarioController::class, 'movimientosPorProducto']); // Ver historial de movimientos
