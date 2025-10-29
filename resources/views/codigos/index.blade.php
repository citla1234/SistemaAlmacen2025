<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Generador QR - OME</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2 class="text-center text-primary mb-4">Generar Código QR</h2>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('codigos.generar') }}" class="card p-4 shadow">
      @csrf
      <div class="mb-3">
        <label class="form-label fw-bold">Texto o Datos del Código</label>
        <textarea name="texto" class="form-control" rows="4" placeholder="Ejemplo: Producto: DIANEAL 4.25% | Lote: R25G13A | Caducidad: 2027-06-01" required></textarea>
      </div>
      <div class="text-center">
        <button class="btn btn-primary px-4" type="submit">
          <i class="fa-solid fa-qrcode me-2"></i> Generar QR
        </button>
      </div>
    </form>
  </div>
</body>
</html>
