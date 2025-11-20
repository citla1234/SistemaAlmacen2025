<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kardex General - OME</title>

  <!-- Bootstrap y Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- ✅ CSS de DataTables (solo se agrega, no quita nada) -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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
      background: #f5f8fb;
      color: var(--texto-negro);
      transition: var(--trans);
      min-height: 100vh;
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

    /* === NAVBAR === */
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
      transition: var(--trans);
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

    /* === CONTENEDOR === */
    .table-container {
      width: 95%;
      margin: 140px auto 40px auto;
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(3, 31, 66, 0.08);
      padding: 35px 25px;
      transition: var(--trans);
      position: relative;
      z-index: 2;
    }
    .table-container h3 {
      font-weight: 900;
      text-align: center;
      color: var(--secundario);
      margin-bottom: 30px;
      font-size: 1.9rem;
    }

    /* === FILTROS === */
    .filters-wrapper {
      background: rgba(255,255,255,0.8);
      padding: 15px 20px;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
      margin-bottom: 25px;
    }
    .filters-form {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      gap: 15px;
    }
    .filters-form label {
      font-weight: 600;
      color: var(--texto-negro);
    }
    .filters-form select,
    .filters-form input[type="week"] {
      min-width: 200px;
      height: 42px;
      border-radius: 8px;
      background-color: #fff;
      color: #000;
      border: 1px solid #ccc;
      padding: 5px 10px;
    }
    .filters-form button {
      height: 42px;
      border-radius: 8px;
      font-weight: 600;
      padding: 0 18px;
    }

    /* === BOTONES DESCARGA === */
    .export-buttons { text-align: center; margin-top: 15px; }
    .btn-export {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      border-radius: 50px;
      padding: 8px 16px;
      font-weight: 700;
      color: white;
      text-decoration: none;
      transition: var(--trans);
      border: none;
    }
    .btn-entradas { background: #16a34a; }
    .btn-salidas { background: #dc2626; }
    .btn-inventario { background: var(--primario); }
    .btn-export:hover { opacity: 0.9; transform: translateY(-2px); }

    /* === TABLA === */
    .table thead th {
      background: var(--primario);
      color: white;
      text-align: center;
      vertical-align: middle;
    }
    .table tbody td {
      text-align: center;
      vertical-align: middle;
      color: var(--texto-negro);
    }
    .table tbody tr:nth-child(odd) { background: #f9fcff; }
    .table tbody tr:hover { background: #eaf6ff; }

    /* 🔹 Ocultar buscador de DataTables (LO RESPETO) */
    .dataTables_filter {
      display: none !important;
    }

    /* === MODO OSCURO === */
    body.dark {
      background: var(--oscuro-bg);
      color: var(--texto-blanco);
    }
    body.dark .navbar-custom {
      background: rgba(8, 18, 37, 0.9);
      border-bottom: 3px solid var(--primario);
    }
    body.dark .navbar-brand span,
    body.dark .nav-link,
    body.dark .btn-admin,
    body.dark h3,
    body.dark td,
    body.dark th,
    body.dark label,
    body.dark select,
    body.dark p {
      color: var(--texto-blanco) !important;
    }
    body.dark .filters-wrapper {
      background: rgba(15,25,45,0.9);
      border: 1px solid rgba(5,190,233,0.25);
    }
    body.dark select, body.dark input, body.dark .form-control {
      background-color: #0e182e !important;
      color: #ffffff !important;
      border: 1px solid rgba(5,190,233,0.4);
    }
    body.dark select option {
      background-color: #0e182e;
      color: #ffffff;
    }
    body.dark .table-container {
      background: var(--oscuro-card);
      border: 1px solid rgba(5,190,233,0.3);
    }
    body.dark .table tbody td { background: #0b1630; }
    body.dark .table tbody tr:hover { background: #102040; }

    /* ⭐ Ajuste suave: tabla un poco más compacta y responsiva */
    .table thead th,
    .table tbody td {
      padding: 6px 8px;
      font-size: 0.9rem;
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
          <li class="nav-item"><a class="nav-link active" href="{{ route('kardex.index') }}"><i class="fa-solid fa-file-lines"></i> Inventario</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a></li>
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

  <!-- ✅ CONTENIDO -->
  <div class="table-container">
    <h3><i class="fa-solid fa-file-lines me-2 text-info"></i>Inventario General</h3>

    <!-- ✅ FILTROS -->
    <div class="filters-wrapper">
      <form method="GET" action="{{ route('kardex.index') }}" class="filters-form flex-wrap flex-lg-nowrap justify-content-center align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
          <label for="catalogo" class="fw-semibold">Catálogo:</label>
          <select name="catalogo" id="catalogo" class="form-select">
            <option value="">Todos los insumos</option>
            <option value="amarilla" {{ request('catalogo')=='amarilla' ? 'selected' : '' }}>Solución Amarilla 1.5%</option>
            <option value="verde" {{ request('catalogo')=='verde' ? 'selected' : '' }}>Solución Verde 2.5%</option>
            <option value="roja" {{ request('catalogo')=='roja' ? 'selected' : '' }}>Solución Roja 4.25%</option>
            <option value="morada" {{ request('catalogo')=='morada' ? 'selected' : '' }}>Solución Morada 6.0%</option>
          </select>
        </div>

        <div class="d-flex align-items-center gap-2">
          <label for="semana" class="fw-semibold">Semana:</label>
          <input type="week" id="semana" name="semana" class="form-control" value="{{ request('semana') }}">
        </div>

        <button type="submit" class="btn btn-primary d-flex align-items-center">
          <i class="fa-solid fa-filter me-1"></i> Filtrar
        </button>
      </form>

      <div class="export-buttons mt-3">
        <a href="{{ route('kardex.descargar', ['tipo'=>'entradas','catalogo'=>request('catalogo'),'semana'=>request('semana')]) }}" class="btn-export btn-entradas"><i class="fa-solid fa-file-excel"></i> Entradas</a>
        <a href="{{ route('kardex.descargar', ['tipo'=>'salidas','catalogo'=>request('catalogo'),'semana'=>request('semana')]) }}" class="btn-export btn-salidas"><i class="fa-solid fa-file-excel"></i> Salidas</a>
        <a href="{{ route('kardex.exportarGeneral') }}" class="btn-export btn-inventario"><i class="fa-solid fa-database"></i> Inventario</a>
      </div>
    </div>

    <div class="table-responsive">
      <table id="tablaKardex" class="table table-bordered align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Código de Barras</th>
            <th>Item ID</th>
            <th>Descripción</th>
            <th>Lote</th>
            <th>Caducidad</th>
            <th>Cantidad (caja)</th>
            <th>Existencias (pz)</th>
            <th>Destino</th>
            <th>Catálogo</th>
            <th>Fecha Registro</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rows->sortBy('id')->values() as $index => $row)
          @php $pz = ($row->existencias ?? 0) * 8; @endphp
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $row->codigo_barras }}</td>
            <td>{{ $row->item_id ?? '—' }}</td>
            <td>{{ $row->descripcion }}</td>
            <td>{{ $row->lote }}</td>
            <td>{{ $row->caducidad ? \Carbon\Carbon::parse($row->caducidad)->format('d/m/Y') : '—' }}</td>
            <td>{{ $row->cantidad }}</td>
            <td><strong>{{ $pz }}</strong> pz</td>
            <td>{{ $row->destino ?? 'Almacén Central' }}</td>
            <td>{{ ucfirst($row->catalogo) }}</td>
            <td>{{ $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') : '—' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#tablaKardex').DataTable({
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [[5,10,25,50,-1],[5,10,25,50,"Todos"]],
        language: {
          lengthMenu: "Mostrar _MENU_ registros por página",
          zeroRecords: "No se encontraron resultados",
          info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
          infoEmpty: "No hay registros disponibles",
          infoFiltered: "(filtrado de _MAX_ registros totales)",
          paginate: { previous: "Anterior", next: "Siguiente" }
        }
      });
    });
  </script>
</body>
</html>
