@extends('layouts.app')

@section('title', '📦 Gestión de Productos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-shadow">
            <div class="card-header bg-primary text-white">
                <h1 class="h4 mb-0">
                    <i class="fas fa-boxes"></i> Gestión de Productos
                </h1>
            </div>
            <div class="card-body">

    {{-- ✅ Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ⚠️ Mensaje de error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🔘 Botones de acción --}}
    <div class="mb-3 text-center">
        <a href="{{ route('productos.create') }}" class="btn btn-primary me-2">➕ Nuevo Producto</a>
        <a href="{{ route('productos.stockBajo') }}" class="btn btn-warning me-2">
            ⚠️ Ver productos con stock bajo
        </a>
        <a href="{{ route('inventario.reporte') }}" class="btn btn-info mb-3">📊 Reporte de Inventario</a>


        {{-- Solo aparece si estás en la vista de stock bajo --}}
        @if(request()->routeIs('productos.stockBajo'))
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                🔙 Ver todos los productos
            </a>
        @endif
    </div>

    {{-- 🧾 Tabla de productos --}}
    <div class="table-responsive shadow-lg rounded">
        <table class="table table-striped table-hover table-bordered align-middle text-center mb-0">
            <thead class="table-primary fw-bold">
                <tr>
                    <th><i class="fas fa-hashtag"></i> ID</th>
                    <th><i class="fas fa-tag"></i> Nombre</th>
                    <th><i class="fas fa-folder"></i> Categoría</th>
                    <th><i class="fas fa-dollar-sign"></i> Precio Venta (S/.)</th>
                    <th><i class="fas fa-cubes"></i> Cantidad</th>
                    <th><i class="fas fa-exclamation-triangle"></i> Stock Mínimo</th>
                    <th><i class="fas fa-cogs"></i> Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr class="@if($producto->cantidad == 0) table-danger @elseif($producto->cantidad <= $producto->stock_minimo) table-warning @else table-light @endif">
                        <td class="text-center fw-bold">{{ $producto->id_producto }}</td>
                        <td class="fw-semibold">{{ $producto->nombre }}</td>
                        <td><span class="badge bg-secondary">{{ $producto->categoria }}</span></td>
                        <td class="text-center fw-bold text-success">{{ 'S/. ' . number_format($producto->precio_venta, 2) }}</td>
                        <td class="text-center">
                            @if($producto->cantidad == 0)
                                <span class="badge bg-danger">{{ $producto->cantidad }}</span>
                            @elseif($producto->cantidad <= $producto->stock_minimo)
                                <span class="badge bg-warning text-dark">{{ $producto->cantidad }}</span>
                            @else
                                <span class="badge bg-success">{{ $producto->cantidad }}</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $producto->stock_minimo }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                {{-- ✏️ Editar --}}
                                <a href="{{ route('productos.edit', $producto->id_producto) }}" 
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- 🗑️ Eliminar --}}
                                <form action="{{ route('productos.destroy', $producto->id_producto) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('¿Eliminar este producto?')" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                                {{-- 🔄 Ajustar Stock --}}
                                <button class="btn btn-sm btn-outline-secondary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#stockModal{{ $producto->id_producto }}" title="Ajustar Stock">
                                    <i class="fas fa-plus-minus"></i>
                                </button>
                            </div>

                            {{-- Modal para Ajustar Stock --}}
                            <div class="modal fade" id="stockModal{{ $producto->id_producto }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-secondary text-white">
                                            <h5 class="modal-title">Ajustar Stock - {{ $producto->nombre }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('productos.ajustarStock', $producto->id_producto) }}" method="POST">
                                            <div class="modal-body">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label">Cantidad</label>
                                                    <input type="number" name="cantidad" min="1" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Tipo</label>
                                                    <select name="tipo" class="form-select">
                                                        <option value="sumar">Sumar</option>
                                                        <option value="restar">Restar</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Descripción</label>
                                                    <input type="text" name="descripcion" placeholder="Descripción" class="form-control">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-primary">Actualizar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted"></i>
                            <p class="mt-2 text-muted">No hay productos registrados.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
        </div>
    </div>
</div>
@endsection
