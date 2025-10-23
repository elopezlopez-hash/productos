@extends('layouts.app')

@section('title', 'Detalle del Servicio')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">🔧 Detalle del Servicio #{{ $servicio->id_servicio }}</h4>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <strong>Cliente:</strong>
                @if($servicio->cliente)
                    {{ $servicio->cliente->nombre }}
                @else
                    <span class="text-muted">Sin asignar</span>
                @endif
            </div>

            <div class="mb-3">
                <strong>Descripción:</strong><br>
                <p>{{ $servicio->descripcion }}</p>
            </div>

            <div class="mb-3">
                <strong>Estado:</strong>
                @if($servicio->estado == 'pendiente')
                    <span class="badge bg-warning text-dark">Pendiente</span>
                @elseif($servicio->estado == 'en_proceso')
                    <span class="badge bg-info text-dark">En Proceso</span>
                @else
                    <span class="badge bg-success">Finalizado</span>
                @endif
            </div>

            <div class="mb-3">
                <strong>Fecha de inicio:</strong>
                <span>{{ $servicio->fecha_inicio ?? 'No registrada' }}</span>
            </div>

            <div class="mb-3">
                <strong>Fecha de finalización:</strong>
                <span>{{ $servicio->fecha_fin ?? 'No registrada' }}</span>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
                <a href="{{ route('servicios.index') }}" class="btn btn-secondary">
                    ← Volver al listado
                </a>

                <div>
                    <a href="{{ route('servicios.edit', $servicio->id_servicio) }}" class="btn btn-warning">
                        ✏️ Editar
                    </a>

                    <form action="{{ route('servicios.destroy', $servicio->id_servicio) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este servicio?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            🗑 Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

