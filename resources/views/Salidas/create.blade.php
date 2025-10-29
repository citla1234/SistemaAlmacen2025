@extends('layouts.app')
@section('title', 'Registrar Salida')

@section('content')
<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="mb-3">Registrar salida de caja</h5>

    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('salidas.store') }}" autocomplete="off">
      @csrf
      <div class="row g-3">
        <!-- Código QR -->
        <div class="col-md-4">
          <label class="form-label">Código QR</label>
          <input name="codigo_qr" id="codigo_qr" class="form-control form-control-lg" required autofocus>
        </div>

        <!-- Catálogo -->
        <div class="col-md-4">
          <label class="form-label">Catálogo</label>
          <select name="catalogo" class="form-select" required>
            <option value="amarilla">Amarilla 1.5%</option>
            <option value="verde">Verde 2.25%</option>
            <option value="roja">Roja 4.25%</option>
          </select>
        </div>

        <!-- Cantidad -->
        <div class="col-md-4">
          <label class="form-label">Cantidad</label>
          <input name="cantidad" type="number" class="form-control" min="1" value="1" required>
        </div>

        <!-- Lote -->
        <div class="col-md-4">
          <label class="form-label">Lote</label>
          <input name="lote" class="form-control">
        </div>

        <!-- Caducidad -->
        <div class="col-md-4">
          <label class="form-label">Caducidad</label>
          <input name="caducidad" class="form-control">
        </div>

        <!-- Descripción -->
        <div class="col-md-4">
          <label class="form-label">Descripción</label>
          <input name="descripcion" class="form-control">
        </div>

        <!-- Destino -->
        <div class="col-md-6">
          <label class="form-label">Destino</label>
          <input name="destino" class="form-control">
        </div>

        <!-- Motivo -->
        <div class="col-md-6">
          <label class="form-label">Motivo</label>
          <input name="motivo" class="form-control">
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-danger">
          <i class="fa fa-truck-arrow-right me-1"></i> Registrar Salida
        </button>
        <a href="{{ route('salidas.index') }}" class="btn btn-outline-secondary">Ver Salidas</a>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('codigo_qr').addEventListener('input', e => {
  const val = e.target.value.trim();
  // Puedes usar ejemplos reales como hiciste en Entradas
  if(val === '10786759249989'){
    document.querySelector('input[name="descripcion"]').value = 'DIANEAL AL 4.25% PD-2 SOLUCIÓN';
    document.querySelector('select[name="catalogo"]').value = 'roja';
    document.querySelector('input[name="lote"]').value = 'R25G13A';
    document.querySelector('input[name="caducidad"]').value = 'JUN 27';
  }
});
</script>
@endsection
