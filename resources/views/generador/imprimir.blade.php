<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Impresión de Códigos de Barras - OME</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
      color: #073673;
      margin: 0;
      padding: 0;
    }

    /* 🔹 Encabezado */
    .navbar-custom {
      background: #ffffff;
      border-bottom: 4px solid #05BEE9;
      padding: 0.8rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar-brand {
      font-size: 1.6rem;
      font-weight: bold;
      color: #073673;
      display: flex;
      align-items: center;
    }

    .navbar-brand img {
      height: 50px;
      margin-right: 10px;
    }

    /* 🔹 Contenedor principal */
    .container-qr {
      padding: 25px;
    }

    /* 🔹 Grid de etiquetas (4x5 por hoja A4) */
    .qr-grid {
      display: grid;
      grid-template-columns: repeat(4, 4.8cm);
      grid-auto-rows: 4.8cm;
      gap: 0.35cm;
      justify-content: center;
      margin: 0 auto;
      width: 21cm;
    }

    /* 🔹 Tarjeta individual */
    .qr-label {
      width: 4.8cm;
      height: 4.8cm;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 6px;
      text-align: center;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      page-break-inside: avoid;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow: hidden;
    }

    .empresa {
      font-weight: 700;
      color: #073673;
      font-size: 0.7rem;
    }

    .barcode {
      width: 100%;
      height: 1.2cm;
      object-fit: contain;
      margin: 2px auto;
    }

    .codigo {
      font-weight: bold;
      font-size: 0.75rem;
      letter-spacing: 1px;
      margin-bottom: 3px;
      color: #000;
    }

    .descripcion {
      font-size: 0.68rem;
      color: #111;
      text-transform: uppercase;
      line-height: 1.1;
      margin-bottom: 2px;
    }

    .info {
      font-size: 0.6rem;
      color: #222;
      line-height: 1.05;
      text-align: left;
      margin-left: 4px;
    }

    /* 🔹 Franja de color según catálogo */
    .qr-label::before {
      content: "";
      display: block;
      width: 100%;
      height: 3px;
      border-radius: 8px 8px 0 0;
      background: var(--color-catalogo);
    }

    /* 🔹 Modo impresión */
    @media print {
      @page { size: A4; margin: 0.4cm; }
      body { background: white !important; }
      .navbar-custom, .btn, .no-print { display: none !important; }
      .qr-grid { gap: 0.25cm; }
      .qr-label { box-shadow: none; border: 1px solid #000; }
    }
  </style>
</head>

<body>
  <!-- 🔷 Encabezado -->
  <nav class="navbar-custom no-print">
    <div class="navbar-brand">
      <img src="{{ asset('img/logo.png') }}" alt="Logo OME">
      OME
    </div>

    <div>
      <a href="{{ route('generador.index') }}" class="btn btn-secondary me-2">
        <i class="fa-solid fa-arrow-left"></i> Volver
      </a>
      <button onclick="window.print()" class="btn btn-primary">
        <i class="fa-solid fa-print"></i> Imprimir
      </button>
    </div>
  </nav>

  <!-- 🔹 Cuerpo -->
  <div class="container-qr">
    <div class="qr-grid">
      @foreach ($codigos as $c)
        @php
          // Detectar color del catálogo
          $color = match(strtolower($c['catalogo'] ?? $c->catalogo)) {
              'amarilla 1.5%', 'amarilla' => '#e0b500',
              'verde 2.25%', 'verde' => '#16a34a',
              'roja 4.25%', 'roja' => '#dc2626',
              'morada icodextrina', 'morada' => '#7b1fa2',
              default => '#073673'
          };
        @endphp

        <div class="qr-label" style="--color-catalogo: {{ $color }};">
          <div class="empresa">Opciones Médicas de Equipamiento</div>

          @if (!empty($c['ruta'] ?? $c->ruta_barras))
            <img src="{{ asset($c['ruta'] ?? $c->ruta_barras) }}" alt="Código de barras" class="barcode">
          @endif

          <div class="codigo">{{ $c['codigo'] ?? $c->codigo_barras }}</div>
          <div class="descripcion">{{ strtoupper($c['descripcion'] ?? $c->descripcion) }}</div>

          <div class="info">
            <strong>Lote:</strong> {{ $c['lote'] ?? $c->lote }}<br>
            <strong>Caducidad:</strong> {{ \Carbon\Carbon::parse($c['caducidad'] ?? $c->caducidad)->format('d/m/Y') }}<br>
            <strong>Catálogo:</strong> {{ ucfirst($c['catalogo'] ?? $c->catalogo) }}<br>
            <strong>Destino:</strong> {{ $c['destino'] ?? $c->destino }}
          </div>
        </div>
      @endforeach
    </div>
  </div>
</body>
</html>
