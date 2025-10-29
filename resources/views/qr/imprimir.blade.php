<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Impresión de Códigos de Barras - OME</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    body {
      background: #f6f8fb;
      font-family: 'Segoe UI', sans-serif;
    }

    .empresa {
      font-weight: bold;
      color: #073673;
      margin-bottom: 4px;
    }

    .codigo {
      font-size: 0.9rem;
      font-weight: bold;
      color: #073673;
      margin-top: 5px;
    }

    .descripcion {
      font-size: 0.8rem;
      color: #222;
    }

    .info {
      font-size: 0.75rem;
      color: #444;
      line-height: 1.2;
    }

    .barcode {
      width: 180px;
      height: 60px;
      display: block;
      margin: 10px auto;
      object-fit: contain;
    }

    .barcode-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 10px;
      text-align: center;
      background: #fff;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
      position: relative;
      overflow: hidden;
    }

    /* Franja superior según color del catálogo */
    .barcode-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      height: 6px;
      width: 100%;
      background-color: var(--color-catalogo, #073673);
      border-top-left-radius: 8px;
      border-top-right-radius: 8px;
    }

    .titulo {
      text-align: center;
      color: #073673;
      font-weight: 700;
      margin-bottom: 20px;
    }

    @media print {
      button, .no-print { display: none !important; }
      body { background: white !important; }
      .barcode-card { box-shadow: none; border: 1px solid #000; page-break-inside: avoid; }
    }
  </style>
</head>
<body>
  <div class="container py-4">
    <div class="text-center mb-4 no-print">
      <h3 class="fw-bold text-primary">OME - Códigos de Barras Generados</h3>
      <button onclick="window.print()" class="btn btn-success me-2">
        <i class="fa fa-print"></i> Imprimir
      </button>
      <a href="{{ route('generador.index') }}" class="btn btn-secondary">Nuevo</a>
    </div>

    <h4 class="titulo">Opciones Médicas de Equipamiento</h4>

    @php
      // 🎨 Color dinámico por catálogo
      $bordeColor = match(strtolower($codigos[0]['catalogo'])) {
          'amarilla' => '#f3c100',
          'verde'    => '#16a34a',
          'roja'     => '#dc2626',
          'morada'   => '#7b1fa2',
          default    => '#073673'
      };
    @endphp

    <div class="row">
      @foreach ($codigos as $c)
        <div class="col-md-3 col-sm-4 col-6 mb-3">
          <div class="barcode-card" style="--color-catalogo: {{ $bordeColor }}">
            <div class="empresa">OME</div>

            @if (!empty($c['ruta_barras']))
              <img src="{{ asset($c['ruta_barras']) }}" alt="Código de Barras" class="barcode">
            @endif

            <div class="codigo">{{ $c['codigo'] }}</div>
            <div class="descripcion">{{ $c['descripcion'] }}</div>

            <div class="info mt-1">
              <strong>Lote:</strong> {{ $c['lote'] }}<br>
              <strong>Caducidad:</strong> {{ \Carbon\Carbon::parse($c['caducidad'])->format('d/m/Y') }}<br>
              <strong>Catálogo:</strong> {{ ucfirst($c['catalogo']) }}
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</body>
</html>
