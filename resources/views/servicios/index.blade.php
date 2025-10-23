<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Servicios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container">
    <h1 class="mb-4 text-center">🔧 Gestión de Servicios</h1>

    {{-- 🔹 Botones principales --}}
    <div class="mb-3 text-center">
        <a href="{{ route('servicios.create') }}" class="btn btn-primary me-2">➕ Nuevo Servicio</a>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary me-2">📦 Ir a Productos</a>
        <a href="{{ route('ventas.index') }}" class="btn btn-success">💰 Ir a Ventas</a>
    </div>

    {{-- 🔹 Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($servicios->isEmpty())
        <div class="alert alert-info text-center">No hay servicios registrados.</div>
    @else
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($servicios as $servicio)
                        <tr class="
                            @if($servicio->estado == 'pendiente') table-warning 
                            @elseif($servicio->estado == 'en_proceso') table-info 
                            @elseif($servicio->estado == 'finalizado') table-success 
                            @endif
                        ">
                            <td>{{ $servicio->id_servicio }}</td>
                            <td>{{ $servicio->cliente->nombre ?? 'Sin cliente' }}</td>
                            <td>{{ $servicio->descripcion }}</td>
                            <td><strong>{{ ucfirst($servicio->estado) }}</strong></td>
                            <td>{{ $servicio->fecha_inicio ?? '-' }}</td>
                            <td>{{ $servicio->fecha_fin ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('servicios.show', $servicio->id_servicio) }}" class="btn btn-info btn-sm">👁 Ver</a>
                                <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-warning btn-sm">✏ Editar</a>
                                <form action="{{ route('servicios.destroy', $servicio->id_servicio) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este servicio?')">🗑 Eliminar</button>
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
