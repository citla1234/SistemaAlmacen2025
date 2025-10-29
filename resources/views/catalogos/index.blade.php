@php
  $amarilla = $amarilla ?? collect([]);
  $verde    = $verde ?? collect([]);
  $roja     = $roja ?? collect([]);
  $morada   = $morada ?? collect([]);
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catálogo de Cajas de Soluciones - OME</title>

  <!-- Bootstrap y FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <style>
    :root {
      --primario: #05BEE9;
      --secundario: #073673;
      --verde: #16a34a;
      --rojo: #dc2626;
      --fondo: #f5f8fb;
      --oscuro-bg: linear-gradient(135deg, #06152b, #0b1d3b 65%, #041021);
      --oscuro-card: rgba(15,26,49,0.9);
      --oscuro-brd: rgba(5,190,233,0.3);
      --texto-blanco: #eaf3ff;
      --trans: all .35s ease;
    }

    body {
      background: var(--fondo);
      font-family: 'Segoe UI', sans-serif;
      color: var(--secundario);
      transition: var(--trans);
    }

    /* ===== NAVBAR ===== */
    .navbar-custom {
      display: flex; align-items: center; justify-content: space-between;
      padding: .9rem 1.5rem;
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
      border-bottom: 3px solid var(--primario);
      box-shadow: 0 4px 18px rgba(0,0,0,.05);
      position: sticky; top: 0; z-index: 1000;
    }
    .navbar-brand { display: flex; align-items: center; gap: .6rem; font-weight: 800; color: var(--secundario); }
    .navbar-brand img { height: 50px; }
    .navbar-menu { display: flex; gap: 1.4rem; flex: 1; justify-content: center; }
    .navbar-menu a {
      text-decoration: none; font-weight: 700; color: var(--secundario);
      transition: var(--trans);
    }
    .navbar-menu a:hover { color: var(--primario); transform: translateY(-2px); }

    .navbar-right { display: flex; align-items: center; gap: 1rem; position: relative; }

    /* === PERFIL DE USUARIO === */
    .dropdown-toggle {
      background: var(--primario);
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 8px 16px;
      font-weight: 600;
      transition: var(--trans);
    }
    .dropdown-toggle:hover {
      background: var(--secundario);
      color: #fff;
    }

    /* === SWITCH MODO OSCURO === */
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
      position: absolute;
      top: 2px; left: 2px;
      width: 24px; height: 24px;
      background: white;
      border-radius: 50%;
      transition: var(--trans);
    }
    .mode-switch.active { background: var(--primario); }
    .mode-switch.active .circle { transform: translateX(27px); }

    /* ===== TARJETAS ===== */
    .container h2 {
      text-align: center; font-weight: 900; color: var(--secundario);
      margin: 40px 0;
    }
    .card {
      border: none; border-radius: 20px; background: #fff;
      box-shadow: 0 8px 22px rgba(3,31,66,.08);
      transition: var(--trans);
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(5,190,233,.25);
    }
    .card i { margin-bottom: 15px; }
    .card h5 { font-weight: 800; }
    .card p { color: #5f6c89; }
    .btn {
      font-weight: 700; border: none; padding: .6rem;
      border-radius: 10px; transition: var(--trans);
    }
    .btn-amarilla { background: #fff8d6; color: #856404; }
    .btn-verde { background: #e7fbe9; color: #155724; }
    .btn-roja { background: #fde2e4; color: #721c24; }
    .btn-morada { background: #f0e6ff; color: #4a148c; }
    .btn:hover { filter: brightness(0.9); transform: scale(1.03); }
  </style>
</head>

<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar-custom">
    <div class="navbar-brand">
      <img src="{{ asset('img/logo.png') }}" alt="Logo OME">
      OME
    </div>

    <div class="navbar-menu">
      <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Inicio</a>
      <a href="{{ route('entradas.escaneo') }}"><i class="fa-solid fa-barcode"></i> Entradas</a>
      <a href="{{ route('salidas.escaneo') }}"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a>
      <a href="{{ route('kardex.index') }}"><i class="fa-solid fa-file-lines"></i> Kardex</a>
      <a href="{{ route('catalogo.index') }}" class="text-primary"><i class="fa-solid fa-list"></i> Catálogos</a>
      <a href="{{ route('generador.index') }}"><i class="fa-solid fa-qrcode"></i> Generador</a>
    </div>
  </nav>

  <!-- ===== CONTENIDO PRINCIPAL ===== -->
  <div class="container">
    <h2><i class="fa-solid fa-box-open me-2 text-info"></i> SOLUCIONES</h2>

    <div class="row text-center g-4">
      <!-- Amarilla -->
      <div class="col-md-3">
        <div class="card h-100 p-4">
          <i class="fa-solid fa-vial fa-4x" style="color:#e0b500"></i>
          <h5>Solución Amarilla 1.5%</h5>
          <p>Cajas registradas: {{ $amarilla->count() }}</p>
          <button class="btn btn-amarilla w-100" data-bs-toggle="modal" data-bs-target="#modalAmarilla">
            <i class="fa-solid fa-eye me-1"></i> Ver Catálogo
          </button>
        </div>
      </div>

      <!-- Verde -->
      <div class="col-md-3">
        <div class="card h-100 p-4">
          <i class="fa-solid fa-vial fa-4x" style="color:#3ea55b"></i>
          <h5>Solución Verde 2.25%</h5>
          <p>Cajas registradas: {{ $verde->count() }}</p>
          <button class="btn btn-verde w-100" data-bs-toggle="modal" data-bs-target="#modalVerde">
            <i class="fa-solid fa-eye me-1"></i> Ver Catálogo
          </button>
        </div>
      </div>

      <!-- Roja -->
      <div class="col-md-3">
        <div class="card h-100 p-4">
          <i class="fa-solid fa-vial fa-4x" style="color:#d9534f"></i>
          <h5>Solución Roja 4.25%</h5>
          <p>Cajas registradas: {{ $roja->count() }}</p>
          <button class="btn btn-roja w-100" data-bs-toggle="modal" data-bs-target="#modalRoja">
            <i class="fa-solid fa-eye me-1"></i> Ver Catálogo
          </button>
        </div>
      </div>

      <!-- Morada -->
      <div class="col-md-3">
        <div class="card h-100 p-4">
          <i class="fa-solid fa-vial fa-4x" style="color:#7b1fa2"></i>
          <h5>Solución Morada (Icodextrina)</h5>
          <p>Cajas registradas: {{ $morada->count() }}</p>
          <button class="btn btn-morada w-100" data-bs-toggle="modal" data-bs-target="#modalMorada">
            <i class="fa-solid fa-eye me-1"></i> Ver Catálogo
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔶 MODALES -->
  @include('catalogos.partials.modal', ['id' => 'Amarilla', 'titulo' => 'Solución Amarilla 1.5%', 'cajas' => $amarilla])
  @include('catalogos.partials.modal', ['id' => 'Verde', 'titulo' => 'Solución Verde 2.25%', 'cajas' => $verde])
  @include('catalogos.partials.modal', ['id' => 'Roja', 'titulo' => 'Solución Roja 4.25%', 'cajas' => $roja])
  @include('catalogos.partials.modal', ['id' => 'Morada', 'titulo' => 'Solución Morada (Icodextrina)', 'cajas' => $morada])

  <!-- Bootstrap JS (necesario para que los modales funcionen) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
