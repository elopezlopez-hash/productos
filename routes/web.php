<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

// 🔹 Página principal: redirige al listado de productos
Route::get('/', function () {
    return redirect()->route('productos.index');
});

// ⚠️ Ver productos con stock bajo (debe ir ANTES del resource)
Route::get('/productos/stock-bajo', [ProductoController::class, 'stockBajo'])
    ->name('productos.stockBajo');

// 🔧 Ajuste de stock
Route::post('/productos/{id}/ajustar-stock', [ProductoController::class, 'ajustarStock'])
    ->name('productos.ajustarStock');

// 🔹 CRUD de productos
Route::resource('productos', ProductoController::class);

// 📦 Reporte de Inventario
Route::get('/inventario/reporte', [App\Http\Controllers\ProductoController::class, 'reporteInventario'])
    ->name('inventario.reporte');

