@extends('layouts.app')
@section('title','Salidas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Salidas registradas</h4>
  <a href="{{ route('salidas.create') }}" class="btn btn-primary">Nueva Salida</a>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr>
        <th>Fecha</th><th>Código</th><th>Catálogo</th><th>Cantidad</th><th>Destino</th><th>Motivo</th><th></th>
      </tr></thead>
      <tbody>
        @forelse($salidas as $s)
        <tr>
          <td>{{ $s->fecha }}</td>
          <td>{{ $s->codigo }}</td>
          <td>{{ ucfirst($s->catalogo) }}</td>
          <td>{{ $s->cantidad }}</td>
          <td>{{ $s->destino }}</td>
          <td>{{ $s->motivo }}</td>
          <td>
            <form method="POST" action="{{ route('salidas.destroy',$s) }}">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Eliminar</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted">Sin datos</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3">{{ $salidas->links() }}</div>
@endsection
