<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kardex General - OME</title>

  <!-- Bootstrap y Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --primario: #05BEE9;
      --secundario: #073673;
      --verde: #16a34a;
      --rojo: #dc2626;
      --fondo: #f5f8fb;
      --oscuro-bg: linear-gradient(135deg, #06152b, #0b1d3b 65%, #041021);
      --oscuro-card: rgba(15, 26, 49, 0.9);
      --oscuro-brd: rgba(5, 190, 233, 0.3);
      --texto-blanco: #eaf3ff;
      --trans: all 0.35s ease;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: var(--fondo);
      color: var(--secundario);
      transition: var(--trans);
    }

    /* ===== NAVBAR FIJA ===== */
    .navbar-custom {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.9rem 1.5rem;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-bottom: 3px solid var(--primario);
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
      z-index: 1000;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      font-weight: 800;
      color: var(--secundario);
    }

    .navbar-brand img { height: 50px; }

    .navbar-menu {
      display: flex;
      gap: 1.4rem;
      flex: 1;
      justify-content: center;
    }

    .navbar-menu a {
      text-decoration: none;
      font-weight: 700;
      color: var(--secundario);
      transition: var(--trans);
    }

    .navbar-menu a:hover { color: var(--primario); transform: translateY(-2px); }

    .navbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
      position: relative;
    }

    /* === PERFIL === */
    .dropdown-toggle {
      background: var(--primario);
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 8px 16px;
      font-weight: 600;
      transition: var(--trans);
    }

    .dropdown-toggle:hover { background: var(--secundario); color: #fff; }

    /* === SWITCH === */
    .mode-switch {
      position: relative;
      width: 55px;
      height: 28px;
      background-color: #ccc;
      border-radius: 50px;
      cursor: pointer;
      transition: var(--trans);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 6px;
    }

    .mode-switch i { font-size: 14px; color: #fff; transition: var(--trans); }
    .mode-switch .circle {
      position: absolute; top: 2px; left: 2px;
      width: 24px; height: 24px;
      background: white; border-radius: 50%;
      transition: var(--trans);
    }
    .mode-switch.active { background: var(--primario); }
    .mode-switch.active .circle { transform: translateX(27px); }

    /* ===== CONTENEDOR ===== */
    .table-container {
      width: 95%;
      margin: 130px auto 40px auto;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(3, 31, 66, 0.08);
      padding: 35px 25px;
      transition: var(--trans);
    }

    .table-container h3 {
      font-weight: 900;
      text-align: center;
      color: var(--secundario);
      margin-bottom: 30px;
      font-size: 1.9rem;
    }

    .btn-print {
      display: block;
      margin: 0 auto 25px auto;
      color: var(--primario);
      border: 2px solid var(--primario);
      border-radius: 10px;
      font-weight: 700;
      transition: var(--trans);
    }

    .btn-print:hover {
      background: var(--primario);
      color: #fff;
      transform: translateY(-2px);
    }

    /* ===== TABLA ===== */
    .table {
      border-radius: 10px;
      overflow: hidden;
      text-align: center;
      font-size: 0.95rem;
    }

    .table thead th {
      background-color: var(--primario);
      color: white;
      text-align: center;
      vertical-align: middle;
      letter-spacing: 0.3px;
      font-size: 0.92rem;
    }

    .table tbody tr:nth-child(odd) { background: #f9fcff; }
    .table tbody tr:hover { background: #e8f7ff; transition: var(--trans); }
    .table td { vertical-align: middle; padding: 0.7rem; }

    /* ===== PAGINACIÓN ===== */
    .pagination {
      justify-content: center;
      margin-top: 25px;
    }

    .page-link {
      color: var(--secundario);
      border-radius: 8px;
      font-weight: 600;
      border: 1px solid #cfe4f7;
      transition: var(--trans);
    }

    .page-link:hover {
      background: var(--primario);
      color: white;
      border-color: var(--primario);
    }

    .page-item.active .page-link {
      background: var(--primario);
      border-color: var(--primario);
      color: #fff;
    }

    /* ===== DARK MODE ===== */
    body.dark { background: var(--oscuro-bg); color: var(--texto-blanco); }
    body.dark .navbar-custom { background: rgba(8, 18, 37, 0.85); border-bottom: 3px solid var(--primario); }
    body.dark .navbar-menu a, body.dark .navbar-brand, body.dark .dropdown-toggle { color: var(--texto-blanco); }
    body.dark .table-container { background: var(--oscuro-card); border: 1px solid var(--oscuro-brd); }
    body.dark .table thead th { background: var(--primario); }
    body.dark .table tbody tr:nth-child(odd) { background: rgba(255, 255, 255, 0.04); }
    body.dark .table tbody tr:hover { background: rgba(5, 190, 233, 0.08); }
  </style>
</head>

<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar-custom">
    <div class="navbar-brand">
      <img src="{{ asset('img/logo.png') }}" alt="Logo OME"> OME
    </div>

    <div class="navbar-menu">
      <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Inicio</a>
      <a href="{{ route('entradas.escaneo') }}"><i class="fa-solid fa-barcode"></i> Entradas</a>
      <a href="{{ route('salidas.escaneo') }}"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a>
      <a href="{{ route('kardex.index') }}" class="text-primary"><i class="fa-solid fa-file-lines"></i> Kardex</a>
      <a href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a>
      <a href="{{ route('generador.index') }}"><i class="fa-solid fa-barcode"></i> Generador</a>
    </div>

    <div class="navbar-right">
      <div class="dropdown">
        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fa-solid fa-user-circle me-1"></i> {{ Auth::user()->name ?? 'Usuario' }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <form action="{{ route('logout') }}" method="POST">@csrf
              <button type="submit" class="dropdown-item text-danger">
                <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
              </button>
            </form>
          </li>
        </ul>
      </div>

      <div class="mode-switch" id="darkModeToggle" title="Cambiar modo">
        <i class="fa-solid fa-moon"></i>
        <i class="fa-solid fa-sun"></i>
        <div class="circle"></div>
      </div>
    </div>
  </nav>

  <!-- ===== CONTENIDO PRINCIPAL ===== -->
  <div class="table-container">
    <h3><i class="fa-solid fa-file-lines me-2 text-info"></i>Kardex General</h3>

    <button class="btn btn-print" onclick="window.print()">
      <i class="fa-solid fa-print"></i> Imprimir
    </button>

    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Código de Barras</th>
            <th>Item ID</th>
            <th>Descripción</th>
            <th>Lote</th>
            <th>Caducidad</th>
            <th>Cantidad (por caja)</th>
            <th>Existencias</th>
            <th>Destino</th>
            <th>Catálogo</th>
            <th>Fecha Registro</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($rows as $row)
          <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->codigo_barras }}</td>
            <td>{{ $row->item_id ?? '—' }}</td>
            <td>{{ $row->descripcion }}</td>
            <td>{{ $row->lote }}</td>
            <td>{{ \Carbon\Carbon::parse($row->caducidad)->format('d/m/Y') }}</td>
            <td>{{ $row->cantidad }}</td>
            <td><strong>{{ $row->existencias }}</strong></td>
            <td>{{ $row->destino ?? 'Almacén Central' }}</td>
            <td>{{ ucfirst($row->catalogo) }}</td>
            <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="11" class="text-center text-muted">No hay registros en el Kardex.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- 🔹 PAGINACIÓN -->
    <div class="mt-4 d-flex justify-content-center">
      {{ $rows->links('pagination::bootstrap-5') }}
    </div>
  </div>

  <script>
    // 🌙 Modo oscuro persistente
    const darkToggle = document.getElementById('darkModeToggle');
    if (localStorage.getItem('theme') === 'dark') {
      document.body.classList.add('dark');
      darkToggle.classList.add('active');
    }
    darkToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      darkToggle.classList.toggle('active');
      localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
