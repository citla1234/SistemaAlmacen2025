@extends('layouts.app') 
@section('title','Registrar Caja')

@section('content')
<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="mb-3">Registrar nueva caja</h5>

    <form method="POST" action="{{ route('entradas.store') }}" autocomplete="off">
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

        <!-- Descripción -->
        <div class="col-md-4">
          <label class="form-label">Descripción</label>
          <input name="descripcion" class="form-control">
        </div>

        <div class="col-md-3">
          <label class="form-label">Lote</label>
          <input name="lote" class="form-control">
        </div>

        <div class="col-md-3">
          <label class="form-label">Fecha de fabricación</label>
          <input name="fecha_fab" type="date" class="form-control">
        </div>

        <div class="col-md-3">
          <label class="form-label">Caducidad</label>
          <input name="caducidad" type="date" class="form-control">
        </div>

        <div class="col-md-3">
          <label class="form-label">Cantidad</label>
          <input name="cantidad" type="number" class="form-control" value="1" min="1">
        </div>

      </div>

      <div class="mt-3">
        <button class="btn btn-primary">
          <i class="fa fa-save me-1"></i> Guardar
        </button>
        <a href="{{ route('entradas.index') }}" class="btn btn-outline-secondary">
          Ver Cajas
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Script opcional: autocompletar datos si escanea un QR conocido -->
<script>
document.getElementById('codigo_qr').addEventListener('input', e => {
  const val = e.target.value.trim();
  if (val === '10786759249989') {
    document.querySelector('input[name="descripcion"]').value = 'DIANEAL AL 4.25% PD-2 SOLUCIÓN';
    document.querySelector('select[name="catalogo"]').value = 'roja';
    document.querySelector('input[name="lote"]').value = 'R25G13A';
    document.querySelector('input[name="fecha_fab"]').value = '2025-07-25';
    document.querySelector('input[name="caducidad"]').value = '2027-06-30';
  }
});
</script>
@endsection
