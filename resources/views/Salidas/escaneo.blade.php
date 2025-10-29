<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escaneo de Salidas - OME</title>

  <!-- Bootstrap, FontAwesome y SweetAlert -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- 🔹 Token CSRF obligatorio -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    :root {
      --primario: #05BEE9;
      --secundario: #073673;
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

    /* === NAVBAR === */
    .navbar-custom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.9rem 1.5rem;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-bottom: 3px solid var(--primario);
      box-shadow: 0 4px 18px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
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

    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .dropdown-item:hover { background: var(--primario); color: #fff; }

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

    /* === TARJETA ESCANEO === */
    .container-scan {
      flex-grow: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 15px;
    }

    .card-scan {
      background: white;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      padding: 50px 40px;
      text-align: center;
      width: 90%;
      max-width: 520px;
      color: var(--secundario);
      border-top: 5px solid var(--primario);
      transition: var(--trans);
    }

    .scan-icon {
      font-size: 3.3rem;
      color: var(--primario);
      margin-bottom: 15px;
      animation: pulse 1.6s infinite;
    }

    h3 {
      font-weight: 900;
      color: var(--secundario);
      font-size: 1.9rem;
      margin-bottom: 10px;
      letter-spacing: 0.5px;
      transition: var(--trans);
    }

    p {
      font-size: 1rem;
      color: #475569;
      margin-bottom: 20px;
      transition: var(--trans);
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.1); }
    }

    #codigo {
      font-size: 1.3rem;
      text-align: center;
      padding: 15px;
      border: 2px solid var(--primario);
      border-radius: 12px;
      letter-spacing: 1px;
      transition: var(--trans);
    }

    #codigo:focus {
      box-shadow: 0 0 12px rgba(5,190,233,0.5);
      outline: none;
    }

    .loader {
      display: none;
      margin: 25px auto;
      border: 4px solid #f3f3f3;
      border-top: 4px solid var(--primario);
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    /* === MODO OSCURO === */
    body.dark { background: var(--oscuro-fondo); color: var(--texto-blanco); }
    body.dark .navbar-custom {
      background: rgba(18, 26, 47, 0.95);
      border-bottom: 3px solid var(--primario);
      box-shadow: 0 4px 14px rgba(5,190,233,0.25);
    }
    body.dark .navbar-menu a,
    body.dark .navbar-brand,
    body.dark .dropdown-toggle,
    body.dark h3,
    body.dark p {
      color: var(--texto-blanco);
    }
    body.dark .card-scan {
      background: var(--oscuro-card);
      box-shadow: 0 8px 20px rgba(5,190,233,0.15);
      color: var(--texto-blanco);
    }
    body.dark #codigo {
      background: #1c2236;
      color: var(--texto-blanco);
      border-color: var(--primario);
    }
  </style>
</head>

<body>
  <!-- ✅ NAVBAR -->
  <nav class="navbar-custom">
    <div class="navbar-brand">
      <img src="{{ asset('img/logo.png') }}" alt="Logo OME"> OME
    </div>

    <div class="navbar-menu">
      <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Inicio</a>
      <a href="{{ route('entradas.escaneo') }}"><i class="fa-solid fa-barcode"></i> Entradas</a>
      <a href="{{ route('salidas.escaneo') }}" class="text-primary"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a>
      <a href="{{ route('kardex.index') }}"><i class="fa-solid fa-file-lines"></i> Kardex</a>
      <a href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a>
      <a href="{{ route('generador.index') }}"><i class="fa-solid fa-qrcode"></i> Generador</a>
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

  <!-- ✅ ESCANEO DE SALIDAS -->
  <div class="container-scan">
    <div class="card-scan">
      <i class="fa-solid fa-truck-arrow-right scan-icon"></i>
      <h3>ESCANEA LA SALIDA</h3>
      <p>Escanea el código de barras del insumo para registrar su salida.</p>

      <input type="text" id="codigo" class="form-control" placeholder="Escanea aquí el código..." autofocus autocomplete="off">
      <div class="loader" id="loader"></div>
    </div>
  </div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('codigo');
    const loader = document.getElementById('loader');
    const toggle = document.getElementById('darkModeToggle');
    const body = document.body;

    // 🌗 MODO OSCURO
    toggle.addEventListener('click', () => {
      body.classList.toggle('dark');
      toggle.classList.toggle('active');
    });

    // 🚚 REGISTRO DE SALIDAS
    input.addEventListener('keypress', async (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        const codigo_barras = input.value.trim();
        if (!codigo_barras) return;

        loader.style.display = 'block';

        try {
          const res = await fetch("{{ route('salidas.registrar') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').content
            },
            body: JSON.stringify({ codigo_barras })
          });

          const data = await res.json();
          loader.style.display = 'none';

          Swal.fire({
            icon: data.success ? 'success' : 'error',
            title: data.message,
            html: `<small>${data.data?.descripcion ?? ''}</small>`,
            confirmButtonColor: '#05BEE9',
            timer: data.success ? 2500 : undefined,
            showConfirmButton: !data.success
          });

          input.value = '';
          input.focus();

        } catch (err) {
          loader.style.display = 'none';
          Swal.fire('Error', 'El servidor no respondió correctamente.', 'error');
          input.value = '';
          input.focus();
        }
      }
    });
  });
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
