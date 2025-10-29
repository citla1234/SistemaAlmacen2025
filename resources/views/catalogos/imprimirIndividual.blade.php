<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de Insumos - OME</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fff;
      color: #000;
      margin: 40px;
    }

    header {
      text-align: center;
      margin-bottom: 30px;
      border-bottom: 2px solid #ccc;
      padding-bottom: 10px;
    }

    header img {
      height: 65px;
      margin-bottom: 10px;
    }

    header h2 {
      color: #000;
      font-weight: 800;
      text-transform: uppercase;
      margin-bottom: 5px;
      letter-spacing: 1px;
    }

    header p {
      font-size: 0.9rem;
      color: #555;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
      font-size: 0.95rem;
    }

    th, td {
      border: 1px solid #d9d9d9;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #f1f1f1;
      color: #000;
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.9rem;
    }

    tr:nth-child(even) {
      background-color: #fafafa;
    }

    .barcode {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 5px;
    }

    .barcode small {
      color: #444;
      font-size: 0.8rem;
    }

    .total-box {
      text-align: right;
      font-weight: 700;
      font-size: 1.1rem;
      border-top: 2px solid #ccc;
      padding-top: 10px;
    }

    .page-break {
      page-break-before: always;
    }

    @media print {
      .no-print { display: none; }
      body { margin: 0; }
      table { page-break-inside: avoid; }
      .page-break { page-break-before: always; }
    }
  </style>
</head>

<body>

  <header>
    <img src="{{ asset('img/logo.png') }}" alt="Logo OME">
    <h2><i class="fa-solid fa-box-open me-2"></i>Reporte de Insumos</h2>
    <p>Generado el {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
  </header>

  <table>
    <thead>
      <tr>
        <th>Código de Barras</th>
        <th>Descripción</th>
        <th>Lote</th>
        <th>Caducidad</th>
        <th>Cantidad</th>
        <th>Referencia</th>
        <th>Factura</th>
        <th>Destino</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($cajas as $index => $caja)
      <tr>
        <td>
          @if($caja->codigo_barras)
            <div class="barcode">
              <img src="{{ asset($caja->codigo_barras) }}" width="140" height="45" alt="Código de barras">
              <small>{{ $caja->codigo_texto ?? '' }}</small>
            </div>
          @else
            <span class="text-muted">Sin código</span>
          @endif
        </td>
        <td>{{ $caja->descripcion }}</td>
        <td>{{ $caja->lote }}</td>
        <td>{{ \Carbon\Carbon::parse($caja->caducidad)->format('d/m/Y') }}</td>
        <td>{{ $caja->cantidad }}</td>
        <td>{{ $caja->referencia ?? '—' }}</td>
        <td>{{ $caja->factura ?? '—' }}</td>
        <td>{{ $caja->destino ?? '—' }}</td>
      </tr>

      {{-- 🔹 salto de página cada 10 registros --}}
      @if(($index + 1) % 10 === 0)
        </tbody></table>
        <div class="page-break"></div>
        <table>
          <thead>
            <tr>
              <th>Código de Barras</th>
              <th>Descripción</th>
              <th>Lote</th>
              <th>Caducidad</th>
              <th>Cantidad</th>
              <th>Referencia</th>
              <th>Factura</th>
              <th>Destino</th>
            </tr>
          </thead>
          <tbody>
      @endif

      @endforeach
    </tbody>
  </table>

  <div class="total-box">
    Total de insumos registrados: <strong>{{ $cajas->sum('cantidad') }}</strong> unidades
  </div>

  <div class="no-print text-center mt-4">
    <button class="btn btn-dark px-4" onclick="window.print()">
      <i class="fa-solid fa-print me-2"></i> Imprimir Reporte
    </button>
  </div>

</body>
</html>
