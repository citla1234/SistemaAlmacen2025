<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de Códigos de Barras - OME</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fff;
      color: #0a1a33;
      margin: 30px;
    }

    h2 {
      text-align: center;
      color: #073673;
      font-weight: 800;
      margin-bottom: 35px;
      font-size: 1.8rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 35px;
      table-layout: fixed;
    }

    th, td {
      border: 1px solid #d4e3f1;
      padding: 12px 10px;
      text-align: center;
      font-size: 1rem;
      vertical-align: middle;
      word-wrap: break-word;
    }

    th {
      background-color: #05BEE9;
      color: #fff;
      font-weight: 700;
      font-size: 1.05rem;
    }

    td img {
      display: block;
      margin: 0 auto;
    }

    .barcode {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      gap: 4px;
    }

    .barcode small {
      color: #333;
      font-size: 0.85rem;
    }

    /* Salto de página automático */
    .page-break {
      page-break-before: always;
    }

    /* Estilos de impresión */
    @media print {
      body { margin: 10mm; color: #000; }
      .no-print { display: none; }
      table { margin-bottom: 25px; }
      h2 { font-size: 1.5rem; color: #000; margin-bottom: 20px; }
      th, td { font-size: 0.95rem; padding: 10px; }
      .page-break { page-break-before: always; }
    }
  </style>
</head>

<body>

  <h2><i class="fa-solid fa-barcode me-2"></i>Reporte de Códigos de Barras</h2>

  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th style="width: 15%;">Código</th>
        <th style="width: 20%;">Descripción</th>
        <th style="width: 10%;">Lote</th>
        <th style="width: 10%;">Caducidad</th>
        <th style="width: 8%;">Cantidad</th>
        <th style="width: 12%;">Referencia</th>
        <th style="width: 10%;">Factura</th>
        <th style="width: 15%;">Destino</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($cajas as $index => $caja)
      <tr>
        <td>
          @if($caja->codigo_barras)
            <div class="barcode">
              <img src="{{ asset($caja->codigo_barras) }}" width="200" height="70" alt="Código de barras">
              <small>{{ $caja->codigo_texto ?? '' }}</small>
            </div>
          @else
            <span class="text-muted fst-italic">Sin código</span>
          @endif
        </td>
        <td>{{ $caja->descripcion }}</td>
        <td>{{ $caja->lote }}</td>
        <td>{{ \Carbon\Carbon::parse($caja->caducidad)->format('d/m/Y') }}</td>
        <td class="fw-bold">{{ $caja->cantidad }}</td>
        <td>{{ $caja->referencia ?? '—' }}</td>
        <td>{{ $caja->factura ?? '—' }}</td>
        <td>{{ $caja->destino ?? '—' }}</td>
      </tr>

      {{-- 🔹 Salto de página cada 10 registros --}}
      @if(($index + 1) % 10 === 0)
        </tbody></table>
        <div class="page-break"></div>
        <table class="table table-striped table-bordered">
          <thead>
            <tr>
              <th style="width: 15%;">Código</th>
              <th style="width: 20%;">Descripción</th>
              <th style="width: 10%;">Lote</th>
              <th style="width: 10%;">Caducidad</th>
              <th style="width: 8%;">Cantidad</th>
              <th style="width: 12%;">Referencia</th>
              <th style="width: 10%;">Factura</th>
              <th style="width: 15%;">Destino</th>
            </tr>
          </thead>
          <tbody>
      @endif
      @endforeach
    </tbody>
  </table>

  <div class="no-print text-center mt-4">
    <button class="btn btn-primary btn-lg px-4" onclick="window.print()">
      <i class="fa-solid fa-print me-2"></i> Imprimir Reporte
    </button>
  </div>

</body>
</html>
