@php
  $amarilla = $amarilla ?? collect([]);
  $verde    = $verde ?? collect([]);
  $roja     = $roja ?? collect([]);
  $morada   = $morada ?? collect([]);
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Catálogo de Cajas de Soluciones - OME</title>

  <!-- Bootstrap y FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --primario: #05BEE9;
      --secundario: #073673;
      --oscuro-bg: #0a1326;
      --oscuro-card: #111d38;
      --texto-blanco: #f4f9ff;
      --texto-negro: #111827;
      --trans: all 0.35s ease;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f4f9ff, #d7ecf9);
      color: var(--secundario);
      transition: var(--trans);
      overflow-x: hidden;
    }

    /* === FONDO ANIMADO === */
    canvas#particles {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: -1;
      background: linear-gradient(135deg, #f4f9ff, #d7ecf9);
    }
    body.dark canvas#particles { background: linear-gradient(135deg, #041021, #0b1a3a); }

    /* === NAVBAR (igual a Kardex) === */
    .navbar-custom {
      background: rgba(255,255,255,0.9);
      border-bottom: 3px solid var(--primario);
      box-shadow: 0 4px 18px rgba(0,0,0,0.05);
      padding: 1rem 2rem;
      height: 95px;
      backdrop-filter: blur(10px);
      z-index: 1000;
    }
    .navbar-brand img { height: 70px; }
    .navbar-brand span {
      font-weight: 800;
      font-size: 1.4rem;
      color: var(--secundario);
    }
    .nav-link {
      color: var(--secundario);
      font-weight: 600;
      text-decoration: none !important;
      transition: var(--trans);
      font-size: 1.05rem;
    }
    .nav-link:hover,
    .nav-link.active { color: var(--primario); }

    .btn-admin {
      background: var(--primario);
      color: white;
      font-weight: 600;
      border-radius: 50px;
      padding: 9px 20px;
      border: none !important;
      box-shadow: none !important;
      transition: var(--trans);
      font-size: 1rem;
    }
    .btn-admin:hover { background: var(--secundario); color: #fff; }

    .mode-switch {
      position: relative;
      width: 50px; height: 25px;
      background: #ccc;
      border-radius: 50px;
      cursor: pointer;
      transition: var(--trans);
    }
    .mode-switch .circle {
      position: absolute; top: 2px; left: 2px;
      width: 21px; height: 21px;
      background: white; border-radius: 50%;
      transition: var(--trans);
    }
    .mode-switch.active { background: var(--primario); }
    .mode-switch.active .circle { transform: translateX(25px); }

    /* === CONTENIDO === */
    .container {
      margin-top: 150px;
      position: relative;
      z-index: 2;
    }
    .container h2 {
      text-align: center;
      font-weight: 900;
      color: var(--secundario);
      margin: 40px 0;
    }

    .card {
      border: none; border-radius: 20px;
      background: #fff;
      box-shadow: 0 8px 22px rgba(3,31,66,.08);
      transition: var(--trans);
      padding: 2rem;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(5,190,233,.25);
    }
    .card i { margin-bottom: 15px; }
    .card h5 { font-weight: 800; }
    .card p { color: #5f6c89; }

    .btn {
      font-weight: 700;
      border: none;
      padding: .6rem;
      border-radius: 10px;
      transition: var(--trans);
    }
    .btn-amarilla { background: #fff8d6; color: #856404; }
    .btn-verde { background: #e7fbe9; color: #155724; }
    .btn-roja { background: #fde2e4; color: #721c24; }
    .btn-morada { background: #f0e6ff; color: #4a148c; }
    .btn:hover { filter: brightness(0.9); transform: scale(1.03); }

    /* === DARK MODE === */
    body.dark { background: #0a1326; color: var(--texto-blanco); }
    body.dark .navbar-custom {
      background: rgba(8, 18, 37, 0.9);
      border-bottom: 3px solid var(--primario);
    }
    body.dark .navbar-brand span,
    body.dark .nav-link,
    body.dark .btn-admin,
    body.dark h2,
    body.dark .card h5,
    body.dark .card p {
      color: var(--texto-blanco) !important;
    }
    body.dark .card { background: var(--oscuro-card); }
  </style>
</head>

<body>
  <canvas id="particles"></canvas>

  <!-- 🌟 NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
        <img src="{{ asset('img/logo.png') }}" alt="Logo OME">
        <span>OME</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuOffcanvas">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center d-none d-lg-flex">
        <ul class="navbar-nav gap-3">
          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('entradas.escaneo') }}"><i class="fa-solid fa-barcode"></i> Entradas</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('salidas.escaneo') }}"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('kardex.index') }}"><i class="fa-solid fa-file-lines"></i> Inventario</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('generador.index') }}"><i class="fa-solid fa-qrcode"></i> Generador</a></li>
        </ul>
      </div>

      <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
          <button class="btn-admin dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="fa-solid fa-user"></i> Administrador OME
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
          <div class="circle"></div>
        </div>
      </div>
    </div>
  </nav>

  <!-- 🌈 CONTENIDO -->
  <div class="container">
    <h2><i class="fa-solid fa-box-open me-2 text-info"></i> SOLUCIONES</h2>

    <div class="row text-center g-4">
      <div class="col-md-3">
        <div class="card h-100">
          <i class="fa-solid fa-vial fa-4x" style="color:#e0b500"></i>
          <h5>Solución Amarilla 1.5%</h5>
          <p>Cajas registradas: {{ $amarilla->count() }}</p>
          <button class="btn btn-amarilla w-100" data-bs-toggle="modal" data-bs-target="#modalAmarilla">
            <i class="fa-solid fa-eye me-1"></i> Ver 
          </button>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card h-100">
          <i class="fa-solid fa-vial fa-4x" style="color:#3ea55b"></i>
          <h5>Solución Verde 2.25%</h5>
          <p>Cajas registradas: {{ $verde->count() }}</p>
          <button class="btn btn-verde w-100" data-bs-toggle="modal" data-bs-target="#modalVerde">
            <i class="fa-solid fa-eye me-1"></i> Ver 
          </button>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card h-100">
          <i class="fa-solid fa-vial fa-4x" style="color:#d9534f"></i>
          <h5>Solución Roja 4.25%</h5>
          <p>Cajas registradas: {{ $roja->count() }}</p>
          <button class="btn btn-roja w-100" data-bs-toggle="modal" data-bs-target="#modalRoja">
            <i class="fa-solid fa-eye me-1"></i> Ver 
          </button>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card h-100">
          <i class="fa-solid fa-vial fa-4x" style="color:#7b1fa2"></i>
          <h5>Solución Morada (Icodextrina)</h5>
          <p>Cajas registradas: {{ $morada->count() }}</p>
          <button class="btn btn-morada w-100" data-bs-toggle="modal" data-bs-target="#modalMorada">
            <i class="fa-solid fa-eye me-1"></i> Ver 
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

  <!-- 🌙 Script -->
  <script>
    const toggle=document.getElementById('darkModeToggle');
    if(localStorage.getItem('theme')==='dark'){document.body.classList.add('dark');toggle.classList.add('active');}
    toggle.addEventListener('click',()=>{document.body.classList.toggle('dark');toggle.classList.toggle('active');
      localStorage.setItem('theme',document.body.classList.contains('dark')?'dark':'light');
    });

    const canvas=document.getElementById('particles');
    const ctx=canvas.getContext('2d');
    let particles=[];
    function resize(){canvas.width=window.innerWidth;canvas.height=window.innerHeight;}
    window.addEventListener('resize',resize);resize();
    for(let i=0;i<80;i++){particles.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,r:Math.random()*2+1,dx:(Math.random()-0.5)*0.6,dy:(Math.random()-0.5)*0.6});}
    function animate(){
      ctx.clearRect(0,0,canvas.width,canvas.height);
      particles.forEach(p=>{
        ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
        ctx.fillStyle='rgba(5,190,233,0.6)';ctx.fill();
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
