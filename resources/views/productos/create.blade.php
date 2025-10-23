@extends('layouts.app')

@section('title', '➕ Nuevo Producto')

@section('content')
<style>
    .translucent-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .translucent-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }
    .gradient-header {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border-radius: 20px 20px 0 0;
        padding: 1.5rem;
    }
    .form-floating {
        margin-bottom: 1.5rem;
    }
    .form-control {
        border: 2px solid rgba(0, 123, 255, 0.1);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(5px);
    }
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        background: rgba(255, 255, 255, 0.95);
        transform: translateY(-2px);
    }
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .btn-professional {
        background: linear-gradient(135deg, #6c757d, #495057);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        color: white;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 10px rgba(108, 117, 125, 0.3);
    }
    .btn-professional::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }
    .btn-professional:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
        background: linear-gradient(135deg, #495057, #343a40);
    }
    .btn-professional:hover::before {
        left: 100%;
    }
    .btn-professional:active {
        transform: translateY(-1px) scale(0.98);
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }
    .btn-success-professional {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        border-radius: 25px;
        padding: 0.75rem 2rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        font-size: 1rem;
    }
    .btn-success-professional::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.6s;
    }
    .btn-success-professional:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
        background: linear-gradient(135deg, #20c997, #17a2b8);
    }
    .btn-success-professional:hover::before {
        left: 100%;
    }
    .btn-success-professional:active {
        transform: translateY(-1px) scale(0.98);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
    }
    .alert-professional {
        background: rgba(220, 53, 69, 0.9);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(220, 53, 69, 0.3);
        border-radius: 15px;
        color: white;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    .input-group-text {
        background: rgba(0, 123, 255, 0.1);
        border: 2px solid rgba(0, 123, 255, 0.1);
        color: #007bff;
        border-radius: 10px 0 0 10px;
    }
    .row > .col {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
</style>

<div class="row justify-content-center">
    <div class="col-12 col-lg-10 col-xl-8">
        <div class="card translucent-card">
            <div class="card-header gradient-header">
                <h1 class="h4 mb-0 d-flex align-items-center">
                    <i class="fas fa-plus me-2"></i>
                    Nuevo Producto
                </h1>
            </div>
            <div class="card-body p-4">
                <a href="{{ route('productos.index') }}" class="btn btn-professional mb-4">
                    <i class="fas fa-arrow-left me-2"></i> Volver
                </a>

                @if ($errors->any())
                    <div class="alert alert-professional">
                        <h6 class="mb-2"><i class="fas fa-exclamation-triangle me-2"></i>Errores de validación:</h6>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('productos.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Nombre del Producto</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ingrese el nombre del producto" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Categoría</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-folder"></i></span>
                                <input type="text" name="categoria" class="form-control" value="{{ old('categoria') }}" placeholder="Categoría del producto">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" placeholder="Descripción detallada del producto">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Precio de Venta</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                <input type="number" step="0.01" name="precio_venta" class="form-control"
                                       value="{{ old('precio_venta') }}" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Precio de Compra</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-shopping-cart"></i></span>
                                <input type="number" step="0.01" name="precio_compra" class="form-control"
                                       value="{{ old('precio_compra') }}" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Cantidad Inicial</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                                <input type="number" name="cantidad" class="form-control"
                                       value="{{ old('cantidad', 0) }}" placeholder="0" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Stock Mínimo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-minus-circle"></i></span>
                                <input type="number" name="stock_minimo" class="form-control"
                                       value="{{ old('stock_minimo', 5) }}" placeholder="5">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-success-professional">
                            <i class="fas fa-save me-2"></i> Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
