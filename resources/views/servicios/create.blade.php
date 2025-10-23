<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Servicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <h1 class="mb-4 text-center">🛠️ Registrar Nuevo Servicio</h1>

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

    {{-- Formulario --}}
    <form action="{{ route('servicios.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        {{-- 🔹 Nombre --}}
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del servicio</label>
            <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ej. Cambio de batería" required>
        </div>

        {{-- 🔹 Cliente --}}
        <div class="mb-3">
            <label for="id_cliente" class="form-label">Cliente</label>
            <select name="id_cliente" id="id_cliente" class="form-select" required>
                <option value="">-- Selecciona un cliente --</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre }}</option>
                @endforeach
            </select>
        </div>

        {{-- 🔹 Descripción --}}
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="3" placeholder="Detalles del servicio"></textarea>
        </div>

        {{-- 🔹 Estado --}}
        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" id="estado" class="form-select">
                <option value="pendiente">Pendiente</option>
                <option value="en_proceso">En proceso</option>
                <option value="finalizado">Finalizado</option>
            </select>
        </div>

        {{-- 🔹 Fechas --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="fecha_inicio" class="form-label">Fecha de inicio</label>
                <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="fecha_fin" class="form-label">Fecha de finalización</label>
                <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
            </div>
        </div>

        {{-- Botones --}}
        <div class="text-center">
            <button type="submit" class="btn btn-primary">💾 Guardar Servicio</button>
            <a href="{{ route('servicios.index') }}" class="btn btn-secondary">↩️ Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>
