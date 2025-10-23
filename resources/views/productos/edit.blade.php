@extends('layouts.app')

@section('title', '✏️ Editar Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-shadow">
            <div class="card-header bg-primary text-white">
                <h1 class="h4 mb-0">
                    <i class="fas fa-edit"></i> Editar Producto
                </h1>
            </div>
            <div class="card-body">
                <a href="{{ route('productos.index') }}" class="btn btn-secondary mb-3">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('productos.update', $producto->id_producto) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" 
                       value="{{ old('nombre', $producto->nombre) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Precio Venta</label>
                    <input type="number" step="0.01" name="precio_venta" class="form-control" 
                           value="{{ old('precio_venta', $producto->precio_venta) }}" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Precio Compra</label>
                    <input type="number" step="0.01" name="precio_compra" class="form-control" 
                           value="{{ old('precio_compra', $producto->precio_compra) }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Categoría</label>
                <input type="text" name="categoria" class="form-control" 
                       value="{{ old('categoria', $producto->categoria) }}">
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control" 
                           value="{{ old('cantidad', $producto->cantidad) }}" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Stock mínimo</label>
                    <input type="number" name="stock_minimo" class="form-control" 
                           value="{{ old('stock_minimo', $producto->stock_minimo) }}">
                </div>
            </div>

                <button class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
            </form>
            </div>
        </div>
    </div>
</div>
@endsection
