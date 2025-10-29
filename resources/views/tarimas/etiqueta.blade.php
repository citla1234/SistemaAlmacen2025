<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Etiqueta de Tarima #{{ $tarima->numero_tarima }}</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    @media print {
      body {
        margin: 0;
        padding: 0;
        -webkit-print-color-adjust: exact;
      }
      .btn-print {
        display: none !important;
      }
    }

    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
      color: #212529;
    }

    .etiqueta-container {
      background: #ffffff;
      border: 2px solid #05BEE9;
      border-radius: 12px;
      padding: 30px;
      max-width: 600px;
      margin: 0 auto;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .etiqueta-header {
      text-align: center;
      border-bottom: 3px solid #05BEE9;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }

    .etiqueta-header img {
      height: 70px;
      margin-bottom: 10px;
    }

    .etiqueta-header h4 {
      color: #073673;
      font-weight: bold;
      margin: 0;
    }

    .qr-section {
      text-align: center;
      margin: 20px 0;
    }

    .qr-section img {
      width: 150px;
      height: 150px;
      border: 2px solid #05BEE9;
      border-radius: 10px;
      padding: 10px;
      background: white;
    }

    .info-section {
      font-size: 1rem;
    }

    .info-section strong {
      color: #073673;
    }

    .info-item {
      display: flex;
      justify-content: space-between;
      border-bottom: 1px dashed #ccc;
      padding: 8px 0;
    }

    .footer-text {
      text-align: center;
      font-size: 0.85rem;
      color: #6c757d;
      margin-top: 20px;
      border-top: 1px solid #dee2e6;
      padding-top: 10px;
    }

    .btn-print {
      display: block;
      margin: 20px auto;
      background: #05BEE9;
      border: none;
      color: white;
      font-weight: bold;
      padding: 12px 25px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .btn-print:hover {
      background: #049fc8;
    }
  </style>
</head>
<body>

  <div class="etiqueta-container">
    <div class="etiqueta-header">
      <img src="{{ asset('img/logo.png') }}" alt="Logo OME">
      <h4>Etiqueta de Tarima</h4>
    </div>

    <div class="qr-section">
      <img src="{{ asset($tarima->codigo_qr) }}" alt="Código QR Tarima">
      <p class="mt-2 fw-semibold">Tarima #{{ $tarima->numero_tarima }}</p>
    </div>

    <div class="info-section">
      <div class="info-item">
        <strong>Producto:</strong> <span>{{ $tarima->producto }}</span>
      </div>
      <div class="info-item">
        <strong>Lote:</strong> <span>{{ $tarima->lote }}</span>
      </div>
      <div class="info-item">
        <strong>Caducidad:</strong> <span>{{ \Carbon\Carbon::parse($tarima->caducidad)->format('d/m/Y') }}</span>
      </div>
      <div class="info-item">
        <strong>Cantidad:</strong> <span>{{ $tarima->cantidad }} unidades</span>
      </div>
      <div class="info-item">
        <strong>Catálogo:</strong> <span>{{ ucfirst($tarima->catalogo) }}</span>
      </div>
      <div class="info-item">
        <strong>Estado:</strong>
        <span>
          @if($tarima->estado === 'Activa')
            <span class="badge bg-success">Activa</span>
          @else
            <span class="badge bg-secondary">Inactiva</span>
          @endif
        </span>
      </div>
    </div>

    <div class="footer-text">
      <p>© {{ date('Y') }} OME - Sistema de Almacén<br>
      Generado automáticamente el {{ now()->format('d/m/Y H:i') }}</p>
    </div>
  </div>

  <button class="btn-print" onclick="window.print()">
    <i class="fa-solid fa-print me-2"></i> Imprimir Etiqueta
  </button>

</body>
</html>
