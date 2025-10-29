<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Tarimas - OME</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap y FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background: #f3f6fa;
      font-family: 'Segoe UI', sans-serif;
      color: #073673;
      transition: background 0.3s ease, color 0.3s ease;
    }

    /* === ENCABEZADO === */
    .navbar-custom {
      background: #ffffff;
      border-bottom: 4px solid #05BEE9;
      padding: 0.8rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }
    .navbar-brand {
      font-size: 1.8rem;
      font-weight: bold;
      color: #073673;
      display: flex;
      align-items: center;
    }
    .navbar-brand img {
      height: 60px;
      margin-right: 10px;
    }
    .navbar-menu {
      display: flex;
      justify-content: center;
      flex-grow: 1;
      gap: 2rem;
      flex-wrap: wrap;
    }
    .navbar-menu a {
      text-decoration: none;
      color: #073673;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    .navbar-menu a:hover {
      color: #0b5ed7;
    }
    .navbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .btn-logout {
      background: transparent;
      border: none;
      color: #073673;
      font-size: 1.4rem;
      cursor: pointer;
    }
    .btn-logout:hover {
      color: #0b5ed7;
    }
    .btn-mode {
      background: transparent;
      border: none;
      font-size: 1.4rem;
      color: #073673;
      cursor: pointer;
    }
    .btn-mode:hover {
      color: #05BEE9;
    }

    /* === CONTENIDO PRINCIPAL === */
    .container-main {
      max-width: 1200px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h2 {
      color: #073673;
      font-weight: bold;
      text-align: center;
      margin-bottom: 30px;
    }

    /* === TABLA === */
    .table thead {
      background: #05BEE9;
      color: white;
    }

    /* === MODO OSCURO === */
    body.dark-mode {
      background: #121212;
      color: #e0e0e0;
    }
    body.dark-mode .navbar-custom {
      background: #1f1f1f;
      border-bottom: 4px solid #05BEE9;
    }
    body.dark-mode .navbar-menu a,
    body.dark-mode .navbar-brand,
    body.dark-mode .btn-logout {
      color: #e0e0e0;
    }
    body.dark-mode .container-main {
      background: #1f1f1f;
      color: white;
    }
    body.dark-mode table {
      color: white;
    }
  </style>
</head>
<body>

  <!-- === ENCABEZADO === -->
  <nav class="navbar-custom">
    <div class="navbar-brand">
      <img src="{{ asset('img/logo.png') }}" alt="Logo OME">
      OME
    </div>

    <div class="navbar-menu">
      <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
      <a href="{{ route('entradas.escaneo') }}"><i class="fa-solid fa-boxes-stacked"></i> Entradas</a>
      <a href="{{ route('salidas.escaneo') }}"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a>
      <a href="{{ route('kardex.index') }}"><i class="fa-solid fa-file-lines"></i> Kardex</a>
      <a href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a>
      <a href="{{ route('tarimas.index') }}"><i class="fa-solid fa-pallet"></i> Tarimas</a>
    </div>

    <div class="navbar-right">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout" title="Cerrar sesión">
          <i class="fa-solid fa-right-from-bracket"></i>
        </button>
      </form>
      <button class="btn-mode" onclick="toggleDarkMode()" title="Modo oscuro">
        <i class="fa-solid fa-moon"></i>
      </button>
    </div>
  </nav>

  <!-- === CONTENEDOR PRINCIPAL === -->
  <div class="container container-main">
    <h2><i class="fa-solid fa-pallet me-2"></i>Gestión de Tarimas</h2>

    <!-- FORMULARIO -->
    <form action="{{ route('tarimas.generar') }}" method="POST" class="row g-3 mb-4">
      @csrf
      <div class="col-md-3">
        <label class="form-label">Número de Tarima</label>
        <input type="number" name="numero_tarima" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Producto</label>
        <input type="text" name="producto" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Lote</label>
        <input type="text" name="lote" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Caducidad</label>
        <input type="date" name="caducidad" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label class="form-label">Cantidad</label>
        <input type="number" name="cantidad" class="form-control" min="1" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Catálogo</label>
        <select name="catalogo" class="form-select" required>
          <option value="">Seleccione...</option>
          <option value="amarilla 1.5%">Amarilla 1.5%</option>
          <option value="verde 2.25%">Verde 2.25%</option>
          <option value="roja 4.25%">Roja 4.25%</option>
          <option value="morada icodextrina">Morada (Icodextrina)</option>
        </select>
      </div>
      <div class="col-md-12 text-center mt-3">
        <button type="submit" class="btn btn-primary px-4">
          <i class="fa-solid fa-plus-circle me-2"></i> Generar Tarima
        </button>
      </div>
    </form>

    <!-- MENSAJE -->
    @if(session('success'))
      <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <!-- TABLA -->
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead>
          <tr>
            <th>#</th>
            <th>Producto</th>
            <th>Lote</th>
            <th>Caducidad</th>
            <th>Cantidad</th>
            <th>Catálogo</th>
            <th>Estado</th>
            <th>Código QR</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tarimas as $tarima)
            <tr>
              <td>{{ $tarima->numero_tarima }}</td>
              <td>{{ $tarima->producto }}</td>
              <td>{{ $tarima->lote }}</td>
              <td>{{ $tarima->caducidad }}</td>
              <td>{{ $tarima->cantidad }}</td>
              <td>{{ ucfirst($tarima->catalogo) }}</td>
              <td>
                <form action="{{ route('tarimas.actualizar') }}" method="POST">
                  @csrf
                  <input type="hidden" name="id" value="{{ $tarima->id }}">
                  <select name="estado" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                    <option value="Activa" {{ $tarima->estado == 'Activa' ? 'selected' : '' }}>Activa</option>
                    <option value="Inactiva" {{ $tarima->estado == 'Inactiva' ? 'selected' : '' }}>Inactiva</option>
                  </select>
                </form>
              </td>
              <td><img src="{{ asset($tarima->codigo_qr) }}" alt="QR" width="70"></td>
              <td>
                <a href="{{ route('tarimas.imprimirEtiqueta', $tarima->id) }}" class="btn btn-outline-primary btn-sm">
                  <i class="fa-solid fa-print"></i> Imprimir
                </a>
              </td>
            </tr>
          @empty
            <tr><td colspan="9" class="text-muted">No hay tarimas registradas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function toggleDarkMode() {
      document.body.classList.toggle('dark-mode');
    }
  </script>
</body>
</html>
