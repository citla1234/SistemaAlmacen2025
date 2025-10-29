
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>QR Generado - OME</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white text-center p-5">
  <h2 class="text-primary fw-bold mb-3">Código QR Generado</h2>

  <div class="mb-4">
    <img src="{{ asset($ruta) }}" alt="QR Code" width="200">
  </div>

  <p><b>Datos codificados:</b><br>{{ $texto }}</p>

  <a href="{{ route('codigos.index') }}" class="btn btn-outline-primary mt-3">
    <i class="fa-solid fa-arrow-left"></i> Generar otro código
  </a>
</body>
</html>
