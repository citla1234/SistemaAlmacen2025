<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Escaneo de Salidas - OME</title>

  <!-- Bootstrap, FontAwesome y SweetAlert -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">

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

    /* === ESCANEO === */
    .center-area {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 95px);
      flex-direction: column;
      text-align: center;
      padding-top: 120px;
    }

    .card-scan {
      background: white;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      padding: 50px 40px;
      width: 90%;
      max-width: 520px;
      border-top: 5px solid var(--primario);
      transition: var(--trans);
    }
    .card-scan:hover { transform: translateY(-5px); }

    .scan-icon {
      font-size: 3.3rem;
      color: var(--primario);
      margin-bottom: 15px;
      animation: pulse 1.6s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.08); }
    }
    h3 { font-weight: 900; color: var(--secundario); margin-bottom: 10px; }
    #codigo {
      font-size: 1.3rem; text-align: center; padding: 15px;
      border: 2px solid var(--primario); border-radius: 12px;
      width: 100%; letter-spacing: 1px;
    }
    #codigo:focus { box-shadow: 0 0 12px rgba(5,190,233,0.5); outline: none; }

    /* === HISTORIAL === */
    .historial-panel {
      position: fixed; bottom: 100px; right: 30px;
      width: 340px; max-height: 350px;
      background: rgba(255,255,255,0.95);
      border-radius: 18px; box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      border: 2px solid var(--primario);
      backdrop-filter: blur(12px);
      overflow: hidden; transform: scale(0.8);
      opacity: 0; pointer-events: none;
      transition: all 0.4s ease; z-index: 50;
    }
    .historial-panel.active { opacity: 1; transform: scale(1); pointer-events: all; }

    .historial-header {
      background: linear-gradient(90deg, #05BEE9, #0598c9);
      color: white; text-align: center;
      font-weight: 700; padding: 10px; font-size: 1rem;
    }
    .historial-list { max-height: 280px; overflow-y: auto; padding: 12px; }
    .historial-item {
      border-left: 4px solid var(--primario);
      background: rgba(240,250,255,0.8);
      border-radius: 10px;
      padding: 10px 14px; font-size: 0.9rem;
      margin-bottom: 8px; transition: var(--trans);
    }
    .historial-item:hover { background: rgba(5,190,233,0.15); transform: translateX(3px); }

    .toggle-historial {
      position: fixed; bottom: 25px; right: 25px;
      background: var(--primario); color: white;
      border: none; border-radius: 50%;
      width: 60px; height: 60px; font-size: 25px;
      cursor: pointer; box-shadow: 0 6px 14px rgba(0,0,0,0.25);
      z-index: 60; transition: var(--trans);
    }
    .toggle-historial:hover { background: var(--secundario); transform: scale(1.1); }

    /* === DARK === */
    body.dark { background: var(--oscuro-bg); color: var(--texto-blanco); }
    body.dark .navbar-custom { background: rgba(15,26,49,0.9); }
    body.dark .navbar-left span,
    body.dark .navbar-menu a,
    body.dark h3 { color: var(--texto-blanco); }
    body.dark .card-scan { background: var(--oscuro-card); }
    body.dark #codigo { background: #1c2236; color: var(--texto-blanco); border-color: var(--primario); }
    body.dark .historial-panel { background: var(--oscuro-card); }
    body.dark .historial-item { background: rgba(5,190,233,0.1); color: var(--texto-blanco); }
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
      <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Inicio</a>
      <a href="{{ route('entradas.escaneo') }}"><i class="fa-solid fa-barcode"></i> Entradas</a>
      <a href="{{ route('salidas.escaneo') }}" class="active"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a>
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

  <!-- ✅ ESCANEO -->
  <div class="center-area">
    <div class="card-scan">
      <i class="fa-solid fa-truck-arrow-right scan-icon"></i>
      <h3>ESCANEA LA SALIDA</h3>
      <p>Escanea el código de barras del insumo para registrar su salida.</p>
      <input type="text" id="codigo" placeholder="Escanea aquí..." autofocus autocomplete="off">
    </div>
  </div>

  <!-- ✅ HISTORIAL -->
  <button class="toggle-historial" id="toggleHistorial" title="Ver historial">
    <i class="fa-solid fa-clock-rotate-left"></i>
  </button>

  <div class="historial-panel" id="historialPanel">
    <div class="historial-header">
      <i class="fa-solid fa-truck me-2"></i> Historial de Salidas
    </div>
    <div class="historial-list" id="listaEscaneos"></div>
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

    // 🚚 ESCANEO DE SALIDAS
    document.addEventListener('DOMContentLoaded',()=>{
      const input=document.getElementById('codigo');
      const lista=document.getElementById('listaEscaneos');
      const panel=document.getElementById('historialPanel');
      const btnToggle=document.getElementById('toggleHistorial');

      btnToggle.addEventListener('click',()=>{panel.classList.toggle('active');});

      input.addEventListener('keypress',async(e)=>{
        if(e.key==='Enter'){
          e.preventDefault();
          const codigo=input.value.trim();
          if(!codigo)return;

          try{
            const res=await fetch("{{ route('salidas.registrar') }}",{
              method:'POST',
              headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=\"csrf-token\"]').content},
              body:JSON.stringify({codigo_barras:codigo})
            });
            const data=await res.json();

            const color=data.data?.catalogo ?? 'default';
            const hora=new Date().toLocaleTimeString();
            const descripcion=data.data?.descripcion ?? '—';

            const item=document.createElement('div');
            item.className=`historial-item ${color.toLowerCase()}`;
            item.innerHTML=`<strong>${codigo}</strong><br><small>${descripcion}</small><br><small>${hora}</small>`;
            lista.prepend(item);
            if(lista.children.length>15)lista.removeChild(lista.lastChild);

            Swal.fire({icon:data.success?'success':'error',title:data.message,timer:1800,showConfirmButton:false});
            input.value='';
          }catch{
            Swal.fire('Error','El servidor no respondió.','error');
            input.value='';
          }
        }
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
