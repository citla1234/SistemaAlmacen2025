<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - OME</title>

  <!-- Bootstrap, FontAwesome y SweetAlert -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --primario: #05BEE9;
      --secundario: #073673;
      --oscuro-bg: linear-gradient(135deg, #06152b, #0b1d3b 65%, #041021);
      --oscuro-card: rgba(15,26,49,0.9);
      --texto-blanco: #eaf3ff;
      --trans: all 0.35s ease;
    }

    /* 🎇 Fondo animado */
    canvas#particles {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: -1;
      background: linear-gradient(135deg, #f4f9ff, #d7ecf9);
      transition: var(--trans);
    }
    body.dark canvas#particles { background: var(--oscuro-bg); }

    body {
      font-family: 'Segoe UI', sans-serif;
      color: var(--secundario);
      background: linear-gradient(135deg, #f3f6fa, #eaf4fb);
      transition: var(--trans);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* === NAVBAR === */
    .navbar-custom {
      position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
      display: flex; align-items: center; justify-content: space-between;
      padding: 1rem 2rem; background: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
      border-bottom: 3px solid var(--primario);
      box-shadow: 0 4px 18px rgba(0,0,0,0.05);
      height: 95px;
    }

    .navbar-left {
      display: flex; align-items: center; gap: 0.8rem;
    }
    .navbar-left img { height: 70px; }
    .navbar-left span { font-weight: 800; font-size: 1.4rem; color: var(--secundario); }

    .navbar-menu {
      display: flex; gap: 2rem; flex: 1; justify-content: center; align-items: center;
    }
    .navbar-menu a {
      text-decoration: none; font-weight: 600; color: var(--secundario);
      display: flex; align-items: center; gap: 0.4rem; transition: var(--trans);
      font-size: 1.1rem;
    }
    .navbar-menu a i { font-size: 1.3rem; }
    .navbar-menu a:hover, .navbar-menu a.active { color: var(--primario); transform: translateY(-2px); }

    .navbar-right {
      display: flex; align-items: center; gap: 1rem;
    }

    /* 🌙 Engrane modo oscuro */
    .mode-switch {
      position: relative; width: 50px; height: 26px;
      background: #ccc; border-radius: 50px; cursor: pointer;
      transition: var(--trans);
    }
    .mode-switch i {
      color: white; font-size: 14px; position: absolute;
      left: 50%; top: 50%; transform: translate(-50%, -50%);
      transition: var(--trans);
    }
    .mode-switch .circle {
      position: absolute; top: 2px; left: 2px;
      width: 22px; height: 22px; border-radius: 50%;
      background: white; transition: var(--trans);
    }
    .mode-switch.active { background: var(--primario); }
    .mode-switch.active .circle { transform: translateX(24px); }

    /* Perfil */
    .btn-user {
      background: var(--primario); color: #fff; border: none;
      border-radius: 50px; padding: 9px 20px; font-weight: 600;
      transition: var(--trans); font-size: 1rem;
    }
    .btn-user:hover { background: var(--secundario); }

    /* Responsive */
    .menu-toggle {
      display: none; font-size: 1.9rem; background: none; border: none; color: var(--secundario);
    }
    @media (max-width: 992px) {
      .navbar-menu {
        position: fixed; top: 95px; right: -100%; flex-direction: column;
        background: rgba(255,255,255,0.97); width: 240px; height: calc(100vh - 95px);
        border-left: 3px solid var(--primario); padding: 1.5rem; box-shadow: -3px 0 10px rgba(0,0,0,0.1);
        transition: right 0.4s ease;
      }
      .navbar-menu.show { right: 0; }
      .menu-toggle { display: block; }
    }

    /* === DASHBOARD === */
    .dashboard-header {
      text-align: center;
      margin-top: 140px;
      margin-bottom: 40px;
      position: relative;
      z-index: 2;
    }
    .dashboard-header h2 { font-weight: 800; }
    .dashboard-header p { color: #64748b; }

    .card-kpi {
      border: none; border-radius: 20px;
      background: white;
      padding: 2rem 1.5rem;
      text-align: center;
      box-shadow: 0 8px 24px rgba(7, 54, 115, 0.1);
      transition: var(--trans);
    }
    .card-kpi:hover { transform: translateY(-8px); }

    .icon {
      width: 90px; height: 90px;
      margin: 0 auto 1rem;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: white; font-size: 2.4rem;
      box-shadow: 0 8px 20px rgba(5,190,233,0.25);
    }
    .bg-entradas { background: linear-gradient(145deg,#22c55e,#86efac); }
    .bg-salidas { background: linear-gradient(145deg,#ef4444,#fca5a5); }
    .bg-inventario { background: linear-gradient(145deg,#0284c7,#7dd3fc); }
    .bg-caducidad { background: linear-gradient(145deg,#facc15,#fde68a); }

    /* === DARK MODE === */
    body.dark {
      background: var(--oscuro-bg);
      color: var(--texto-blanco);
    }
    body.dark .navbar-custom {
      background: rgba(15,26,49,0.9);
      border-bottom: 3px solid var(--primario);
    }
    body.dark .navbar-left span,
    body.dark .navbar-menu a,
    body.dark .dashboard-header h2,
    body.dark .dashboard-header p {
      color: var(--texto-blanco);
    }
    body.dark .card-kpi {
      background: var(--oscuro-card);
      color: var(--texto-blanco);
      box-shadow: 0 8px 20px rgba(5,190,233,0.15);
    }
  </style>
</head>

<body>
  <canvas id="particles"></canvas>

  <!-- ✅ NAVBAR UNIFICADO -->
  <nav class="navbar-custom">
    <div class="navbar-left">
      <img src="{{ asset('img/logo.png') }}" alt="Logo OME">
      <span>OME</span>
    </div>

    <button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>

    <div class="navbar-menu" id="navbarMenu">
      <a href="{{ route('dashboard') }}" class="active"><i class="fa-solid fa-house"></i> Inicio</a>
      <a href="{{ route('entradas.escaneo') }}"><i class="fa-solid fa-barcode"></i> Entradas</a>
      <a href="{{ route('salidas.escaneo') }}"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a>
      <a href="{{ route('kardex.index') }}"><i class="fa-solid fa-file-lines"></i> Inventario</a>
      <a href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a>
      <a href="{{ route('generador.index') }}"><i class="fa-solid fa-qrcode"></i> Generador</a>
    </div>

    <div class="navbar-right">
      <div class="dropdown">
        <button class="btn-user dropdown-toggle" type="button" data-bs-toggle="dropdown">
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
        <i class="fa-solid fa-gear"></i>
        <div class="circle"></div>
      </div>
    </div>
  </nav>

  <!-- ✅ CONTENIDO -->
  <div class="dashboard-header">
    <h2>MONITOREO DE INSUMO DEL ALMACÉN OME</h2>
    <p>Resumen general de actividad y existencias</p>
  </div>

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

  <!-- ✅ SCRIPT -->
  <script>
    // 🌙 MODO OSCURO
    const toggle = document.getElementById('darkModeToggle');
    if (localStorage.getItem('theme') === 'dark') {
      document.body.classList.add('dark');
      toggle.classList.add('active');
    }
    toggle.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      toggle.classList.toggle('active');
      localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
    });

    // 🧭 MENÚ RESPONSIVE
    const menuToggle = document.getElementById('menuToggle');
    const navbarMenu = document.getElementById('navbarMenu');
    menuToggle.addEventListener('click', () => {
      navbarMenu.classList.toggle('show');
    });

    // 🌌 Fondo animado
    const canvas=document.getElementById('particles');
    const ctx=canvas.getContext('2d');
    let particles=[];
    function resize(){canvas.width=window.innerWidth;canvas.height=window.innerHeight;}
    window.addEventListener('resize',resize);resize();
    for(let i=0;i<80;i++){particles.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,r:Math.random()*2+1,dx:(Math.random()-0.5)*0.6,dy:(Math.random()-0.5)*0.6});}
    function animate(){
      ctx.clearRect(0,0,canvas.width,canvas.height);
      particles.forEach(p=>{
        ctx.beginPath();
        ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
        ctx.fillStyle='rgba(5,190,233,0.6)';
        ctx.fill();
        p.x+=p.dx;p.y+=p.dy;
        if(p.x<0||p.x>canvas.width)p.dx*=-1;
        if(p.y<0||p.y>canvas.height)p.dy*=-1;
      });
      requestAnimationFrame(animate);
    }animate();
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
