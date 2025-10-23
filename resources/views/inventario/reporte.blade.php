<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>📦 Reporte de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1 class="mb-4 text-center">📦 Reporte de Inventario</h1>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary mb-3">⬅ Volver a Productos</a>

    @if($productos->isEmpty())
        <div class="alert alert-info">No hay productos registrados.</div>
    @else
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio Venta (S/)</th>
                    <th>Cantidad</th>
                    <th>Stock Mínimo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $p)
                    @php
                        if ($p->cantidad <= 0) {
                            $estado = ['Sin stock', 'danger'];
                        } elseif ($p->cantidad <= $p->stock_minimo) {
                            $estado = ['Stock bajo', 'warning'];
                        } else {
                            $estado = ['Disponible', 'success'];
                        }
                    @endphp
                    <tr class="text-center">
                        <td>{{ $p->id_producto }}</td>
                        <td>{{ $p->nombre }}</td>
                        <td>{{ $p->categoria }}</td>
                        <td>{{ number_format($p->precio_venta, 2) }}</td>
                        <td>{{ $p->cantidad }}</td>
                        <td>{{ $p->stock_minimo }}</td>
                        <td>
                            <span class="badge bg-{{ $estado[1] }}">{{ $estado[0] }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
</body>
</html>
