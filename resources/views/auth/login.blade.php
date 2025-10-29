<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - OME</title>

  <!-- Bootstrap y FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* === FONDO GENERAL === */
    body {
      background: linear-gradient(135deg, #eaf6fb, #dbeef7, #f8fcff);
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    /* Burbujas animadas de fondo */
    body::before, body::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      background: radial-gradient(circle at center, rgba(5,190,233,0.15), transparent 70%);
      animation: float 10s infinite ease-in-out alternate;
      z-index: 0;
    }

    body::before { width: 300px; height: 300px; top: -80px; right: -60px; }
    body::after { width: 400px; height: 400px; bottom: -100px; left: -80px; animation-delay: 2s; }

    @keyframes float {
      0% { transform: translateY(0); opacity: 0.7; }
      100% { transform: translateY(25px); opacity: 1; }
    }

    /* === TARJETA LOGIN === */
    .login-container {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(10px);
      border-radius: 18px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
      padding: 45px 50px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      transition: all 0.3s ease;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-logo {
      width: 90px;
      margin-bottom: 15px;
      transition: transform 0.3s ease;
    }

    .login-logo:hover {
      transform: scale(1.05);
    }

    .login-title {
      font-weight: 800;
      color: #073673;
      font-size: 1.7rem;
      margin-bottom: 25px;
      letter-spacing: 0.5px;
    }

    /* === INPUTS === */
    .input-group {
      position: relative;
      margin-bottom: 20px;
    }

    .input-icon {
      position: absolute;
      left: 15px;
      top: 12px;
      color: #05BEE9;
    }

    .form-control {
      border-radius: 12px;
      border: 1.5px solid #cde3f1;
      padding: 12px 15px 12px 40px;
      font-size: 1rem;
      transition: all 0.3s;
    }

    .form-control:focus {
      border-color: #05BEE9;
      box-shadow: 0 0 10px rgba(5,190,233,0.2);
      outline: none;
    }

    /* Ícono ver contraseña */
    .toggle-password {
      position: absolute;
      right: 15px;
      top: 12px;
      color: #6c757d;
      cursor: pointer;
      transition: color 0.3s;
    }

    .toggle-password:hover {
      color: #05BEE9;
    }

    /* === BOTÓN LOGIN === */
    .btn-login {
      background: linear-gradient(90deg, #05BEE9, #0598c9);
      border: none;
      color: #fff;
      border-radius: 12px;
      font-weight: 600;
      padding: 12px;
      width: 100%;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(5,190,233,0.25);
    }

    .btn-login:hover {
      background: linear-gradient(90deg, #0598c9, #05BEE9);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(5,190,233,0.4);
    }

    .login-footer {
      margin-top: 25px;
      font-size: 0.9rem;
      color: #6c757d;
    }

    .login-footer a {
      color: #05BEE9;
      text-decoration: none;
      font-weight: 600;
    }

    .login-footer a:hover {
      text-decoration: underline;
    }

    /* === ERRORES === */
    .text-danger {
      font-size: 0.85rem;
      text-align: left;
      margin-top: -10px;
      margin-bottom: 10px;
      color: #d9534f;
    }

    /* === RESPONSIVE === */
    @media (max-width: 480px) {
      .login-container {
        padding: 35px 25px;
      }
      .login-title {
        font-size: 1.4rem;
      }
    }
  </style>
</head>

<body>

  <div class="login-container">
    <img src="{{ asset('img/logo.png') }}" alt="Logo OME" class="login-logo">

    <h3 class="login-title">Iniciar Sesión</h3>

    @if(session('error'))
      <div class="alert alert-danger py-2">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" novalidate>
      @csrf

      <div class="input-group">
        <i class="fa-solid fa-envelope input-icon"></i>
        <input 
          type="email"
          name="email"
          class="form-control @error('email') is-invalid @enderror"
          placeholder="Correo electrónico"
          value="{{ old('email') }}"
          required autofocus>
        @error('email')
          <span class="text-danger">{{ $message }}</span>
        @enderror
      </div>

      <div class="input-group">
        <i class="fa-solid fa-lock input-icon"></i>
        <input 
          type="password"
          id="password"
          name="password"
          class="form-control @error('password') is-invalid @enderror"
          placeholder="Contraseña"
          required>
        <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
        @error('password')
          <span class="text-danger">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="btn-login">
        <i class="fa-solid fa-right-to-bracket me-2"></i> Entrar
      </button>
    </form>

    <div class="login-footer">
      <p>© {{ date('Y') }} <b>OME</b> – Sistema de Almacén</p>
    </div>
  </div>

  <!-- JS -->
  <script>
    // Mostrar / ocultar contraseña
    document.getElementById('togglePassword').addEventListener('click', function () {
      const password = document.getElementById('password');
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });
  </script>

</body>
</html>
