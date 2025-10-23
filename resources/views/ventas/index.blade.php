<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <h1 class="mb-4 text-center">🧾 Gestión de Ventas</h1>

    {{-- 🔹 Botones principales --}}
    <div class="mb-3 text-center">
        <a href="{{ route('ventas.create') }}" class="btn btn-primary me-2">➕ Nueva Venta</a>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary me-2">📦 Ir a Productos</a>
        <a href="{{ route('ventas.index') }}" class="btn btn-outline-dark">🔄 Mostrar Todo</a>
    </div>

    {{-- 🔹 Mensajes de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📊 Resumen rápido --}}
    @php
        $totalVentas = $ventas->count();
        $totalMonto = $ventas->sum('total');
        $promedio = $totalVentas > 0 ? $totalMonto / $totalVentas : 0;
    @endphp

    <div class="row text-center mb-4">
        <div class="col-md-4">
            <div class="card border-primary shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total de Ventas</h5>
                    <h3 class="text-primary">{{ $totalVentas }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Monto Total Vendido (S/.)</h5>
                    <h3 class="text-success">{{ number_format($totalMonto, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Promedio por Venta</h5>
                    <h3 class="text-warning">{{ number_format($promedio, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔍 Filtro de ventas --}}
    <form method="GET" action="{{ route('ventas.index') }}" class="row g-3 mb-4 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Desde</label>
            <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Hasta</label>
            <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
        </div>

        {{-- 🔹 Campo de búsqueda de cliente --}}
        <div class="col-md-4">
            <label class="form-label">Buscar Cliente</label>
            <div class="input-group">
                <span class="input-group-text">👤</span>
                <input 
                    type="text" 
                    name="cliente" 
                    class="form-control" 
                    placeholder="Nombre o apellido del cliente..." 
                    value="{{ request('cliente') }}">
                @if(request('cliente') || request('desde') || request('hasta'))
                    <a href="{{ route('ventas.index') }}" class="btn btn-outline-danger">✖</a>
                @endif
            </div>
        </div>

        <div class="col-md-2 text-center">
            <button type="submit" class="btn btn-outline-primary w-100">🔍 Filtrar</button>
        </div>
    </form>

    {{-- 🔹 Listado de ventas --}}
    @if($ventas->isEmpty())
        <div class="alert alert-info text-center">No hay ventas registradas con los filtros aplicados.</div>
    @else
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>ID Venta</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Total (S/.)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ventas as $venta)
                        <tr>
                            <td>{{ $venta->id_venta }}</td>
                            <td>{{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}</td>
                            <td>{{ $venta->cliente->nombre ?? 'Sin cliente' }}</td>
                            <td><strong>{{ number_format($venta->total, 2) }}</strong></td>
                            <td class="text-center">
                                <a href="{{ route('ventas.show', $venta->id_venta) }}" class="btn btn-info btn-sm">
                                    🧾 Ver Detalle
                                </a>
                                <a href="{{ route('ventas.pdf', $venta->id_venta) }}" class="btn btn-secondary btn-sm" target="_blank">
                                    📄 PDF
                                </a>
                                <form action="{{ route('ventas.destroy', $venta->id_venta) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Estás seguro de eliminar esta venta?')">
                                        🗑 Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

