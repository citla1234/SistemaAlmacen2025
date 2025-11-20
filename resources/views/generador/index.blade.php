<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Generador de Códigos de Barras - OME</title>

  <!-- Bootstrap, FontAwesome y SweetAlert -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
      background: linear-gradient(135deg, #f3f6fa, #eaf4fb);
      color: var(--secundario);
      min-height: 100vh;
      transition: var(--trans);
      overflow-x: hidden;
    }

    canvas#particles {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: -1;
      background: linear-gradient(135deg, #f4f9ff, #d7ecf9);
    }
    body.dark canvas#particles { background: linear-gradient(135deg, #041021, #0b1a3a); }

    /* === NAVBAR (igual a Kardex y Catálogo) === */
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

    /* === FORMULARIO === */
    .container-main {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 135px 15px 40px;
      z-index: 2;
    }
    .card-form {
      background: white;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      padding: 50px 40px;
      width: 95%;
      max-width: 850px;
      border-top: 5px solid var(--primario);
      text-align: center;
      transition: var(--trans);
    }
    .card-form:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(5,190,233,0.25); }

    h3 { font-weight: 800; color: var(--secundario); margin-bottom: 25px; }
    label { font-weight: 600; color: var(--secundario); font-size: 0.9rem; }

    .form-control, .form-select {
      border-radius: 10px;
      border: 1.5px solid #bcd4f2;
      font-size: 0.9rem;
      padding: 8px 12px;
      transition: var(--trans);
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--primario);
      box-shadow: 0 0 10px rgba(5,190,233,0.3);
    }

    .btn-primary {
      background-color: var(--primario);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      padding: 10px 25px;
      box-shadow: 0 6px 15px rgba(5,190,233,0.3);
      transition: var(--trans);
    }
    .btn-primary:hover {
      background-color: #04a5c9;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(5,190,233,0.4);
    }

    /* === DARK MODE === */
    body.dark {
      background: var(--oscuro-bg);
      color: var(--texto-blanco);
    }
    body.dark .navbar-custom {
      background: rgba(8,18,37,0.9);
      border-bottom: 3px solid var(--primario);
    }
    body.dark .navbar-brand span,
    body.dark .nav-link,
    body.dark .btn-admin,
    body.dark label,
    body.dark h3 {
      color: var(--texto-blanco) !important;
    }
    body.dark .card-form {
      background: var(--oscuro-card);
      color: var(--texto-blanco);
      border: 1px solid rgba(5,190,233,0.3);
    }
    body.dark .form-control,
    body.dark .form-select {
      background: rgba(255,255,255,0.08);
      color: var(--texto-blanco);
      border-color: rgba(5,190,233,0.4);
    }
    body.dark option {
      background-color: #0f1a31;
      color: #fff;
    }
  </style>
</head>

<body>
  <canvas id="particles"></canvas>

  <!-- ✅ NAVBAR -->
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
          <li class="nav-item"><a class="nav-link" href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('generador.index') }}"><i class="fa-solid fa-qrcode"></i> Generador</a></li>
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

  <!-- ✅ FORMULARIO -->
  <div class="container-main">
    <div class="card-form">
      <h3><i class="fa-solid fa-barcode me-2 text-info"></i>Generador de códigos</h3>
      <form id="formGenerador" action="{{ route('generador.generar') }}" method="POST">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <label>Catálogo</label>
            <select name="catalogo" class="form-select" required>
              <option value="">Selecciona...</option>
              <option value="amarilla">Solución Amarilla 1.5%</option>
              <option value="verde">Solución Verde 2.25%</option>
              <option value="roja">Solución Roja 4.25%</option>
              <option value="morada">Solución Morada (Icodextrina)</option>
            </select>
          </div>

          <div class="col-md-6">
            <label>Descripción</label>
            <input type="text" name="descripcion" class="form-control"
                   placeholder="Ejemplo: DIANEAL 1.5% PD-2 SOLUCIÓN"
                   minlength="5" maxlength="100" required>
          </div>

          <div class="col-md-6">
            <label>Lote</label>
            <input type="text" name="lote" class="form-control"
                   placeholder="Ejemplo: R25G13A"
                   pattern="[A-Za-z0-9]{3,15}" required>
          </div>

          <div class="col-md-6">
            <label>Caducidad</label>
            <input type="date" name="caducidad" class="form-control" min="{{ date('Y-m-d') }}" required>
          </div>

          <div class="col-md-6">
            <label>Cantidad de Cajas</label>
            <input type="number" name="cantidad" class="form-control" min="1" max="1000"
                   placeholder="Ejemplo: 10" required>
          </div>

          <div class="col-md-6">
            <label>Destino</label>
            <input type="text" name="destino" class="form-control"
                   placeholder="Ejemplo: Almacén A" minlength="3" maxlength="50" required>
          </div>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary btn-lg">
            <i class="fa-solid  me-2"></i> Generar
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- 🌙 SCRIPT -->
  <script>
    // 🌙 MODO OSCURO
    const toggle=document.getElementById('darkModeToggle');
    if(localStorage.getItem('theme')==='dark'){document.body.classList.add('dark');toggle.classList.add('active');}
    toggle.addEventListener('click',()=>{document.body.classList.toggle('dark');toggle.classList.toggle('active');
      localStorage.setItem('theme',document.body.classList.contains('dark')?'dark':'light');
    });

    // ⚠️ VALIDACIÓN SWEETALERT
    const form=document.getElementById('formGenerador');
    form.addEventListener('submit',e=>{
      const inputs=form.querySelectorAll('input, select');
      for(const el of inputs){
        if(!el.checkValidity()){
          e.preventDefault();
          Swal.fire({
            icon:'warning',
            title:'Campo inválido',
            text:`Por favor revisa el campo: "${el.previousElementSibling.textContent}"`,
            confirmButtonColor:'#05BEE9'
          });
          el.focus();
          return;
        }
      }
    });

    // ✨ Fondo animado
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
