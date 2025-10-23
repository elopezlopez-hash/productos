<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura de Venta #{{ $venta->id_venta }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
        .factura-box {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .total {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .botones {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body class="p-4">

<div class="container factura-box">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>🧾 Factura de Venta</h2>
        <span class="text-muted">Fecha: {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}</span>
    </div>

    <div class="mb-3">
        <h5>Cliente:</h5>
        <p>{{ $venta->cliente->nombre ?? 'Sin cliente registrado' }}</p>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID Producto</th>
                <th>Nombre</th>
                <th>Cantidad</th>
                <th>Precio Unitario (S/.)</th>
                <th>Subtotal (S/.)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->producto->id_producto }}</td>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>{{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td>{{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-end mt-3">
        <p class="total">💰 Total: S/. {{ number_format($venta->total, 2) }}</p>
    </div>

    <div class="botones mt-4">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">⬅ Volver</a>
        <button onclick="window.print()" class="btn btn-outline-primary">🖨 Imprimir</button>
        {{-- Botón para PDF (futuro uso) --}}
        <a href="{{ route('ventas.pdf', $venta->id_venta) }}" class="btn btn-danger">📄 Exportar PDF</a>
    </div>
</div>

</body>
</html>
