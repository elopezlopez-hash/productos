<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Servicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
    <h1 class="mb-4 text-center">✏️ Editar Servicio</h1>

    <form action="{{ route('servicios.update', $servicio->id_servicio) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        {{-- 🔹 Nombre del servicio --}}
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del servicio</label>
            <input type="text" name="nombre" id="nombre" 
                   class="form-control" 
                   value="{{ $servicio->nombre }}" 
                   placeholder="Ej. Cambio de aceite" 
                   required>
        </div>

        {{-- 🔹 Cliente --}}
        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="id_cliente" class="form-select">
                <option value="">-- Seleccionar cliente --</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id_cliente }}" {{ $servicio->id_cliente == $cliente->id_cliente ? 'selected' : '' }}>
                        {{ $cliente->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- 🔹 Descripción --}}
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3" required>{{ $servicio->descripcion }}</textarea>
        </div>

        {{-- 🔹 Estado y Fechas --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select" required>
                    <option value="pendiente" {{ $servicio->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="en_proceso" {{ $servicio->estado == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                    <option value="finalizado" {{ $servicio->estado == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha inicio</label>
                <input type="date" name="fecha_inicio" class="form-control" value="{{ $servicio->fecha_inicio }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha fin</label>
                <input type="date" name="fecha_fin" class="form-control" value="{{ $servicio->fecha_fin }}">
            </div>
        </div>

        {{-- 🔹 Botones --}}
        <div class="text-center">
            <button type="submit" class="btn btn-primary me-2">💾 Actualizar</button>
            <a href="{{ route('servicios.index') }}" class="btn btn-secondary">↩️ Volver</a>
        </div>
    </form>
</div>
</body>
</html>

