<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Generador de Códigos de Barras - OME</title>

  <!-- Bootstrap, FontAwesome y SweetAlert -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
      transition: var(--trans);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* === NAVBAR === */
    .navbar-custom {
      position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0.9rem 1.5rem; background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-bottom: 3px solid var(--primario);
      box-shadow: 0 4px 18px rgba(0,0,0,0.05);
    }
    .navbar-brand { display: flex; align-items: center; gap: .6rem; font-weight: 800; color: var(--secundario); }
    .navbar-brand img { height: 50px; }
    .navbar-menu { display: flex; gap: 1.4rem; flex: 1; justify-content: center; }
    .navbar-menu a { text-decoration: none; font-weight: 700; color: var(--secundario); transition: var(--trans); }
    .navbar-menu a:hover { color: var(--primario); transform: translateY(-2px); }
    .navbar-right { display: flex; align-items: center; gap: 1rem; }

    /* Perfil */
    .dropdown-toggle {
      background: var(--primario); color: #fff; border: none; border-radius: 50px;
      padding: 8px 16px; font-weight: 600; transition: var(--trans);
    }
    .dropdown-toggle:hover { background: var(--secundario); color: #fff; }
    .dropdown-menu { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .dropdown-item:hover { background: var(--primario); color: #fff; }

    /* === FORMULARIO === */
    .container-main { flex-grow: 1; display: flex; justify-content: center; align-items: flex-start; padding: 120px 15px 40px; }
    .card-form {
      background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      padding: 50px 40px; text-align: center; width: 95%; max-width: 850px;
      color: var(--secundario); border-top: 5px solid var(--primario);
    }
    label { font-weight: 600; color: var(--secundario); font-size: 0.9rem; }
    .form-control, .form-select {
      border-radius: 10px; border: 1.5px solid #bcd4f2; font-size: 0.9rem; padding: 8px 12px;
      transition: var(--trans);
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--primario); box-shadow: 0 0 10px rgba(5,190,233,0.3);
    }
    .btn-primary {
      background-color: var(--primario); border: none; border-radius: 10px;
      font-weight: 600; padding: 10px 20px;
    }
    .btn-primary:hover { background-color: #04a5c9; transform: translateY(-2px); }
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
      <a href="{{ route('salidas.escaneo') }}"><i class="fa-solid fa-truck-arrow-right"></i> Salidas</a>
      <a href="{{ route('kardex.index') }}"><i class="fa-solid fa-file-lines"></i> Kardex</a>
      <a href="{{ route('catalogo.index') }}"><i class="fa-solid fa-list"></i> Catálogos</a>
      <a href="{{ route('generador.index') }}" class="text-primary"><i class="fa-solid fa-barcode"></i> Generador</a>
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
    </div>
  </nav>

  <!-- ✅ FORMULARIO PRINCIPAL -->
  <div class="container-main">
    <div class="card-form">
      <h3><i class="fa-solid fa-barcode me-2"></i>Generador de Códigos de Barras</h3>

      <form action="{{ route('generador.generar') }}" method="POST">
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
            <input type="text" name="descripcion" class="form-control" placeholder="Ejemplo: DIANEAL 1.5% PD-2 SOLUCIÓN" required>
          </div>

          <div class="col-md-6">
            <label>Lote</label>
            <input type="text" name="lote" class="form-control" placeholder="Ejemplo: R25G13A" required>
          </div>

          <div class="col-md-6">
            <label>Caducidad</label>
            <input type="date" name="caducidad" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label>Cantidad de Cajas</label>
            <input type="number" name="cantidad" class="form-control" min="1" max="1000" value="10" required>
          </div>

          <div class="col-md-6">
            <label>Destino</label>
            <input type="text" name="destino" class="form-control" placeholder="Ejemplo: Almacén A" required>
          </div>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary btn-lg">
            <i class="fa-solid fa-barcode me-2"></i> Generar Códigos
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
