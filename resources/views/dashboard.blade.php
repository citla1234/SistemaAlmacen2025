<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - OME</title>

  <!-- Bootstrap, FontAwesome y SweetAlert -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --primario: #05BEE9;
      --secundario: #073673;
      --verde: #14b8a6;
      --oscuro-fondo: linear-gradient(135deg, #0a1a33, #000814);
      --oscuro-card: rgba(18, 26, 47, 0.95);
      --texto-blanco: #ffffff;
      --trans: all 0.4s ease;
    }

    body {
      background: linear-gradient(135deg, #f3f6fa, #eaf4fb);
      font-family: 'Segoe UI', sans-serif;
      color: var(--secundario);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      transition: var(--trans);
    }

    /* NAVBAR */
    .navbar-custom {
      background: #ffffff;
      border-bottom: 4px solid var(--primario);
      padding: 0.8rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }

    .navbar-brand {
      font-size: 1.6rem;
      font-weight: bold;
      color: var(--secundario);
      display: flex;
      align-items: center;
    }

    .navbar-brand img { height: 50px; margin-right: 10px; }

    .navbar-menu {
      display: flex;
      justify-content: center;
      flex-grow: 1;
      gap: 1.8rem;
    }

    .navbar-menu a {
      text-decoration: none;
      color: var(--secundario);
      font-weight: 600;
      transition: var(--trans);
    }

    .navbar-menu a:hover { color: var(--primario); transform: translateY(-2px); }

    .navbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
      position: relative;
    }

    /* SWITCH MODO OSCURO */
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

    /* PERFIL */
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

    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .dropdown-item:hover {
      background: var(--primario);
      color: #fff;
    }

    /* HEADER */
    .dashboard-header {
      text-align: center;
      margin: 60px 0 40px;
    }

    .dashboard-header h2 {
      color: var(--secundario);
      font-weight: 800;
      transition: var(--trans);
    }

    .dashboard-header p {
      color: #64748b;
      font-size: 1rem;
      transition: var(--trans);
    }

    /* TARJETAS PROFESIONALES */
    .card-kpi {
      border: none;
      border-radius: 20px;
      background: linear-gradient(180deg, #ffffff 0%, #f9fcff 100%);
      padding: 2rem 1.5rem;
      text-align: center;
      box-shadow: 0 8px 24px rgba(7, 54, 115, 0.1);
      transition: var(--trans);
      position: relative;
      overflow: hidden;
      color: var(--secundario);
    }

    .card-kpi::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 5px;
      background: linear-gradient(90deg, var(--primario), var(--verde));
      border-radius: 20px 20px 0 0;
    }

    .card-kpi:hover {
      transform: translateY(-8px);
      box-shadow: 0 14px 30px rgba(7, 54, 115, 0.2);
    }

    .card-kpi .icon {
      width: 90px; height: 90px;
      margin: 0 auto 1rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--primario);
      color: #fff;
      font-size: 2.4rem;
      box-shadow: 0 8px 20px rgba(5, 190, 233, 0.25);
      transition: var(--trans);
    }

    .card-kpi:hover .icon { transform: scale(1.1) rotate(5deg); }

    .card-kpi h6 {
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: .5px;
      color: #64748b;
      margin-bottom: 0.6rem;
      transition: var(--trans);
    }

    .card-kpi h3 {
      font-weight: 800;
      font-size: 2.4rem;
      margin: 0;
      transition: var(--trans);
    }

    .card-kpi::after {
      content: "";
      position: absolute;
      bottom: -60px; right: -60px;
      width: 140px; height: 140px;
      background: radial-gradient(circle, rgba(5,190,233,0.2) 0%, transparent 70%);
      border-radius: 50%;
      transition: all .4s ease;
    }

    .card-kpi:hover::after {
      transform: scale(1.2);
      opacity: .9;
    }

    /* COLORES DE ICONOS */
    .bg-entradas {background: linear-gradient(145deg,#22c55e,#86efac);}
    .bg-salidas {background: linear-gradient(145deg,#ef4444,#fca5a5);}
    .bg-inventario {background: linear-gradient(145deg,#0284c7,#7dd3fc);}
    .bg-caducidad {background: linear-gradient(145deg,#facc15,#fde68a);}

    /* ===== MODO OSCURO ===== */
    body.dark { background: var(--oscuro-fondo); color: var(--texto-blanco); }
    body.dark .navbar-custom { background: rgba(18,26,47,0.95); border-bottom-color: var(--primario); }
    body.dark .navbar-menu a,
    body.dark .navbar-brand,
    body.dark .dashboard-header h2,
    body.dark .dashboard-header p { color: var(--texto-blanco); }

    body.dark .card-kpi {
      background: var(--oscuro-card);
      box-shadow: 0 8px 20px rgba(5,190,233,0.15);
      color: var(--texto-blanco);
    }
    body.dark .card-kpi h6, 
    body.dark .card-kpi h3 { color: var(--texto-blanco); }
    body.dark .dropdown-menu { background: #1e293b; color: var(--texto-blanco); }
    body.dark .dropdown-item:hover { background: var(--primario); color: #fff; }
  </style>
</head>

<body>
  <!-- ✅ NAVBAR -->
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

      <div class="mode-switch" id="darkModeToggle">
        <i class="fa-solid fa-moon"></i>
        <i class="fa-solid fa-sun"></i>
        <div class="circle"></div>
      </div>
    </div>
  </nav>

  <!-- ✅ HEADER -->
  <div class="dashboard-header">
    <h2>MONITOREO DE INSUMO DEL ALMACÉN OME</h2>
    <p>Resumen general de actividad y existencias</p>
  </div>

  <!-- ✅ TARJETAS -->
  <div class="container pb-5">
    <div class="row g-4 justify-content-center">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-kpi">
          <div class="icon bg-entradas"><i class="fa-solid fa-box-open"></i></div>
          <h6>Entradas del día</h6>
          <h3>{{ $entradasHoy ?? 0 }}</h3>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-kpi">
          <div class="icon bg-salidas"><i class="fa-solid fa-truck-arrow-right"></i></div>
          <h6>Salidas del día</h6>
          <h3>{{ $salidasHoy ?? 0 }}</h3>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-kpi">
          <div class="icon bg-inventario"><i class="fa-solid fa-warehouse"></i></div>
          <h6>Inventario total</h6>
          <h3>{{ $totalArticulos ?? 0 }}</h3>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-kpi">
          <div class="icon bg-caducidad"><i class="fa-solid fa-triangle-exclamation"></i></div>
          <h6>Próximos a caducar</h6>
          <h3>{{ $productosCaducidad ?? 0 }}</h3>
        </div>
      </div>
    </div>
  </div>

  <script>
    // 🌙 Modo oscuro persistente
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (localStorage.getItem('theme') === 'dark') {
      document.body.classList.add('dark');
      darkModeToggle.classList.add('active');
    }
    darkModeToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      darkModeToggle.classList.toggle('active');
      localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
