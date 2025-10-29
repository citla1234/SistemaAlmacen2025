@extends('layouts.app')

@section('content')
<div class="container mt-5">
  <h2 class="text-center mb-4 fw-bold" style="color: #6a1b9a;">
    <i class="fa-solid fa-boxes-stacked"></i> Catálogo de Cajas Morada (Icodextrina)
  </h2>

  <div class="table-responsive shadow-sm rounded">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead style="background-color: #e1bee7; color: #4a0072;">
        <tr>
          <th>Código QR</th>
          <th>Descripción</th>
          <th>Lote</th>
          <th>Caducidad</th>
          <th>Cantidad</th>
          <th>Fecha Entrada</th>
          <th>Hora Entrada</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($cajas as $caja)
        <tr>
          <td>
            @if($caja->codigo_qr)
              <img src="{{ asset($caja->codigo_qr) }}" width="60" alt="QR">
            @else
              <span class="text-muted">Sin QR</span>
            @endif
          </td>
          <td>{{ $caja->descripcion ?? 'Sin descripción' }}</td>
          <td>{{ $caja->lote ?? 'N/A' }}</td>
          <td>{{ $caja->caducidad ?? 'N/A' }}</td>
          <td>{{ $caja->cantidad }}</td>
          <td>{{ $caja->fecha_entrada ? \Carbon\Carbon::parse($caja->fecha_entrada)->format('d/m/Y') : 'N/A' }}</td>
          <td>{{ $caja->hora_entrada ?? 'N/A' }}</td>
          <td>
            @if($caja->estado === 'en_almacen')
              <span class="badge bg-success">En almacén</span>
            @else
              <span class="badge bg-secondary">Fuera</span>
            @endif
          </td>
          <td>
            <a href="{{ route('catalogos.imprimirEtiqueta', $caja->id) }}" class="btn btn-sm btn-outline-primary">
              <i class="fa-solid fa-print"></i> Imprimir
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="text-muted">No hay cajas registradas en este catálogo.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
