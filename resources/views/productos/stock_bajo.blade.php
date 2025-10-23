@extends('layouts.app')

@section('title', '⚠️ Productos con Stock Bajo')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .translucent-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        border-radius: 25px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        animation: fadeInUp 0.8s ease-out;
    }
    .translucent-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.2);
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .gradient-header {
        background: linear-gradient(135deg, #ff7b7b 0%, #ffb347 50%, #ff6b6b 100%);
        color: white;
        border-radius: 25px 25px 0 0;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }
    .gradient-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: shimmer 3s infinite;
    }
    @keyframes shimmer {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .table-professional {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    .table-professional thead {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table-professional thead th {
        border: none;
        padding: 1.5rem 1rem;
        position: relative;
    }
    .table-professional thead th::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background: rgba(255, 255, 255, 0.5);
        transition: all 0.3s ease;
    }
    .table-professional thead th:hover::after {
        width: 80%;
        left: 10%;
    }
    .table-professional tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    .table-professional tbody tr:hover {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 152, 0, 0.1) 100%);
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    .table-professional tbody td {
        padding: 1.2rem 1rem;
        vertical-align: middle;
    }
    .btn-professional {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        border: none;
        border-radius: 30px;
        padding: 0.75rem 2rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        font-size: 0.9rem;
    }
    .btn-professional::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.6s;
    }
    .btn-professional:hover {
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 10px 30px rgba(52, 152, 219, 0.4);
        background: linear-gradient(135deg, #2980b9 0%, #21618c 100%);
    }
    .btn-professional:hover::before {
        left: 100%;
    }
    .btn-professional:active {
        transform: translateY(-2px) scale(0.98);
        box-shadow: 0 6px 20px rgba(52, 152, 219, 0.3);
    }
    .alert-professional {
        background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(39, 174, 96, 0.3);
        border-radius: 20px;
        color: white;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(39, 174, 96, 0.2);
        animation: bounceIn 0.8s ease-out;
    }
    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
    .quantity-badge {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-weight: 700;
        display: inline-block;
        box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3);
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3); }
        50% { box-shadow: 0 3px 20px rgba(231, 76, 60, 0.5); }
        100% { box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3); }
    }
    .stock-indicator {
        position: relative;
        display: inline-block;
        width: 100%;
        height: 8px;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 4px;
        overflow: hidden;
        margin-top: 0.5rem;
    }
    .stock-indicator::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        background: linear-gradient(90deg, #e74c3c, #f39c12);
        border-radius: 4px;
        animation: fillBar 1.5s ease-out;
    }
    @keyframes fillBar {
        from { width: 0; }
        to { width: 100%; }
    }
    .card-body {
        padding: 2rem;
    }
    .table-responsive {
        margin-top: 1.5rem;
    }
    h1 {
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .badge {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        font-weight: 600;
    }
</style>

<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card translucent-card">
            <div class="card-header gradient-header">
                <h1 class="h4 mb-0 d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Productos con Stock Bajo
                    <span class="badge bg-light text-dark ms-2">{{ $productosBajoStock->count() }}</span>
                </h1>
            </div>
            <div class="card-body p-4">
                <a href="{{ route('productos.index') }}" class="btn btn-professional mb-4">
                    <i class="fas fa-arrow-left me-2"></i> Volver a todos los productos
                </a>

                @if($productosBajoStock->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-professional align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="py-3"><i class="fas fa-hashtag"></i> ID</th>
                                    <th class="py-3"><i class="fas fa-tag"></i> Nombre</th>
                                    <th class="py-3"><i class="fas fa-folder"></i> Categoría</th>
                                    <th class="py-3"><i class="fas fa-cubes"></i> Cantidad</th>
                                    <th class="py-3"><i class="fas fa-minus-circle"></i> Stock Mínimo</th>
                                    <th class="py-3"><i class="fas fa-dollar-sign"></i> Precio Venta</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosBajoStock as $producto)
                                    <tr>
                                        <td class="fw-semibold">{{ $producto->id_producto }}</td>
                                        <td class="fw-medium">{{ $producto->nombre }}</td>
                                        <td>{{ $producto->categoria }}</td>
                                        <td><span class="quantity-badge">{{ $producto->cantidad }}</span></td>
                                        <td>{{ $producto->stock_minimo }}</td>
                                        <td class="fw-bold text-success">S/. {{ number_format($producto->precio_venta, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-professional text-center py-4">
                        <i class="fas fa-check-circle fa-2x mb-3"></i>
                        <h5>No hay productos con stock bajo</h5>
                        <p class="mb-0">¡Excelente! Todos los productos están por encima del stock mínimo.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

