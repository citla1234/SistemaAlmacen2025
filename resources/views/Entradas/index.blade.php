@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h4 class="mb-4 text-primary fw-bold">Cajas registradas</h4>

    <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Código QR</th>
                <th>Descripción</th>
                <th>Catálogo</th>
                <th>Cantidad</th>
                <th>Tipo Movimiento</th>
                <th>Estado</th>
                <th>Fecha Entrada</th>
                <th>Hora Entrada</th>
                <th>Fecha Salida</th>
                <th>Hora Salida</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($entradas as $entrada)
            <tr>
                <td>{{ $entrada->id }}</td>
                <td>{{ $entrada->codigo_qr }}</td>
                <td>{{ $entrada->descripcion ?? '—' }}</td>
                <td>{{ ucfirst($entrada->catalogo) }}</td>
                <td>{{ $entrada->cantidad }}</td>
                <td>
                    @if($entrada->tipo_movimiento === 'entrada')
                        <span class="badge bg-success">Entrada</span>
                    @elseif($entrada->tipo_movimiento === 'salida')
                        <span class="badge bg-danger">Salida</span>
                    @else
                        <span class="badge bg-secondary">—</span>
                    @endif
                </td>
                <td>
                    @if($entrada->estado === 'en_almacen')
                        <span class="badge bg-primary">En almacén</span>
                    @elseif($entrada->estado === 'fuera')
                        <span class="badge bg-warning text-dark">Fuera</span>
                    @else
                        <span class="badge bg-secondary">—</span>
                    @endif
                </td>
                <td>{{ $entrada->fecha_entrada ? \Carbon\Carbon::parse($entrada->fecha_entrada)->format('d/m/Y') : '—' }}</td>
                <td>{{ $entrada->hora_entrada ?? '—' }}</td>
                <td>{{ $entrada->fecha_salida ? \Carbon\Carbon::parse($entrada->fecha_salida)->format('d/m/Y') : '—' }}</td>
                <td>{{ $entrada->hora_salida ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-muted py-4">No hay registros de cajas todavía.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
