<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="p-4">
<div class="container">
    <h1 class="mb-4">🧾 Registrar Nueva Venta</h1>

    <a href="{{ route('ventas.index') }}" class="btn btn-secondary mb-3">⬅ Volver a Ventas</a>

    {{-- Mensajes de error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('ventas.store') }}">
        @csrf

        {{-- Cliente --}}
        <div class="mb-3">
            <label for="id_cliente" class="form-label">Cliente (opcional)</label>
            <input type="number" name="id_cliente" id="id_cliente" class="form-control" placeholder="ID del cliente">
        </div>

        {{-- Productos --}}
        <h5 class="mt-4 mb-3">🛒 Productos Vendidos</h5>

        <div id="productos-container">
            <div class="row g-2 producto-item align-items-center mb-2">
                <div class="col-md-5">
                    <label class="form-label">Producto (ID)</label>
                    <input type="number" name="productos[0][id]" class="form-control" placeholder="ID del producto" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="productos[0][cantidad]" class="form-control" placeholder="Cantidad" required>
                </div>
                <div class="col-md-2 text-center">
                    <button type="button" class="btn btn-danger btn-sm mt-4" onclick="eliminarProducto(this)">🗑</button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-sm btn-success mb-3" onclick="agregarProducto()">➕ Agregar otro producto</button>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">💾 Registrar Venta</button>
        </div>
    </form>
</div>

<script>
let index = 1;

function agregarProducto() {
    const container = document.getElementById('productos-container');
    const row = document.createElement('div');
    row.classList.add('row', 'g-2', 'producto-item', 'align-items-center', 'mb-2');
    row.innerHTML = `
        <div class="col-md-5">
            <input type="number" name="productos[${index}][id]" class="form-control" placeholder="ID del producto" required>
        </div>
        <div class="col-md-5">
            <input type="number" name="productos[${index}][cantidad]" class="form-control" placeholder="Cantidad" required>
        </div>
        <div class="col-md-2 text-center">
            <button type="button" class="btn btn-danger btn-sm" onclick="eliminarProducto(this)">🗑</button>
        </div>
    `;
    container.appendChild(row);
    index++;
}

function eliminarProducto(button) {
    button.closest('.producto-item').remove();
}
</script>
</body>
</html>
