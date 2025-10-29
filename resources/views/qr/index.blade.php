<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Generador de Códigos QR - OME</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2 class="text-center text-primary mb-4 fw-bold">Generador de Códigos QR - OME</h2>

    <form action="{{ route('qr.generar') }}" method="POST" class="card shadow p-4 mx-auto" style="max-width: 600px;">
      @csrf
      <div class="mb-3">
        <label class="form-label fw-semibold">Producto</label>
        <input type="text" name="producto" class="form-control" placeholder="Nombre del producto" required>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Lote</label>
          <input type="text" name="lote" class="form-control" placeholder="Ej: R25G13A" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label fw-semibold">Caducidad</label>
          <input type="date" name="caducidad" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Cantidad de códigos a generar</label>
        <input type="number" name="cantidad" class="form-control" min="1" max="500" value="10" required>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary btn-lg">Generar Códigos QR</button>
      </div>
    </form>
  </div>
</body>
</html>
