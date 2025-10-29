<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Impresión de Códigos - OME</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background: #fff; }
  .qr-item {
    border: 1px solid #ccc;
    border-radius: 10px;
    padding: 10px;
    margin: 10px;
    width: 220px;
    text-align: center;
    font-size: 0.9rem;
  }
  .qr-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
  }
</style>
</head>
<body>
<div class="container mt-4 text-center">
  <h3 class="text-primary">Códigos Generados - OME</h3>
  <p class="text-muted">Imprime y coloca cada código según el catálogo</p>

  <div class="qr-grid">
    @foreach($codigos as $codigo)
      <div class="qr-item">
        <strong>{{ $codigo['producto'] }}</strong><br>
        <small>Lote: {{ $codigo['lote'] }}</small><br>
        <small>Catálogo: {{ $codigo['catalogo'] }}</small><br>
        <small>Vigencia: {{ $codigo['caducidad_inicio'] }} → {{ $codigo['caducidad_fin'] }}</small><br><br>
        <img src="{{ asset($codigo['ruta']) }}" alt="QR" width="150"><br>
        <small>Código #{{ $codigo['numero'] }}</small>
      </div>
    @endforeach
  </div>
</div>
</body>
</html>
