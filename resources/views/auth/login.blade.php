<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - OME</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap y FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --primario: #05BEE9;
      --secundario: #073673;
      --oscuro-bg: linear-gradient(135deg, #041021, #0b1a3a);
      --texto-blanco: #eaf3ff;
      --trans: all 0.35s ease;
    }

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
      transition: var(--trans);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    /* === TARJETA LOGIN === */
    .login-container {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 18px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      padding: 45px 50px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      animation: fadeIn 0.8s ease;
      z-index: 1;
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
    .login-logo:hover { transform: scale(1.05); }

    .login-title {
      font-weight: 800;
      color: var(--secundario);
      font-size: 1.7rem;
      margin-bottom: 25px;
    }

    /* === INPUTS === */
    .input-group { position: relative; margin-bottom: 20px; }
    .input-icon { position: absolute; left: 15px; top: 12px; color: var(--primario); }

    .form-control {
      border-radius: 12px;
      border: 1.5px solid #cde3f1;
      padding: 12px 15px 12px 40px;
      font-size: 1rem;
      transition: var(--trans);
    }

    .form-control:focus {
      border-color: var(--primario);
      box-shadow: 0 0 10px rgba(5,190,233,0.25);
      outline: none;
    }

    .toggle-password {
      position: absolute;
      right: 15px;
      top: 12px;
      color: #6c757d;
      cursor: pointer;
      transition: color 0.3s;
    }
    .toggle-password:hover { color: var(--primario); }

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
      color: var(--primario);
      text-decoration: none;
      font-weight: 600;
    }
    .login-footer a:hover { text-decoration: underline; }

    .text-danger {
      font-size: 0.85rem;
      text-align: left;
      margin-top: -10px;
      margin-bottom: 10px;
      color: #d9534f;
    }

    /* === DARK MODE === */
    body.dark .login-container {
      background: rgba(15, 26, 49, 0.9);
      border: 1px solid rgba(5,190,233,0.3);
      color: var(--texto-blanco);
    }
    body.dark .login-title { color: var(--texto-blanco); }
    body.dark .form-control {
      background: rgba(255,255,255,0.1);
      color: white;
      border: 1px solid rgba(5,190,233,0.4);
    }
    body.dark .form-control:focus { box-shadow: 0 0 10px rgba(5,190,233,0.4); }
    body.dark .btn-login { box-shadow: 0 5px 15px rgba(5,190,233,0.4); }
  </style>
</head>

<body>
  <canvas id="particles"></canvas>

  <div class="login-container">
    <img src="{{ asset('img/logo.png') }}" alt="Logo OME" class="login-logo">
    <h3 class="login-title">Iniciar Sesión</h3>

    @if(session('error'))
      <div class="alert alert-danger py-2">{{ session('error') }}</div>
    @endif

    <form id="loginForm" action="{{ route('login.post') }}" method="POST" novalidate>
      @csrf

      <div class="input-group">
        <i class="fa-solid fa-envelope input-icon"></i>
        <input 
          type="email"
          name="email"
          id="email"
          class="form-control @error('email') is-invalid @enderror"
          placeholder="Correo electrónico"
          value="{{ old('email') }}"
          required
          pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$"
          title="Introduce un correo válido (ejemplo@dominio.com)">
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
          minlength="6"
          maxlength="50"
          required
          title="La contraseña debe tener al menos 6 caracteres.">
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
      <p>Sistema de Almacén OME</p>
    </div>
  </div>

  <!-- 🌌 VALIDACIONES Y EFECTOS -->
  <script>
    // === Fondo animado ===
    const canvas = document.getElementById('particles');
    const ctx = canvas.getContext('2d');
    let particles = [];
    function resize(){ canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
    window.addEventListener('resize', resize); resize();

    for(let i=0;i<80;i++){
      particles.push({
        x: Math.random()*canvas.width,
        y: Math.random()*canvas.height,
        r: Math.random()*2+1,
        dx: (Math.random()-0.5)*0.6,
        dy: (Math.random()-0.5)*0.6
      });
    }

    function animate(){
      ctx.clearRect(0,0,canvas.width,canvas.height);
      particles.forEach(p=>{
        ctx.beginPath();
        ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
        ctx.fillStyle='rgba(5,190,233,0.6)';
        ctx.fill();
        p.x+=p.dx; p.y+=p.dy;
        if(p.x<0||p.x>canvas.width)p.dx*=-1;
        if(p.y<0||p.y>canvas.height)p.dy*=-1;
      });
      requestAnimationFrame(animate);
    }
    animate();

    // === Mostrar / ocultar contraseña ===
    document.getElementById('togglePassword').addEventListener('click', function() {
      const password = document.getElementById('password');
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });

    // === Validación con SweetAlert antes de enviar ===
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const email = document.getElementById('email');
      const password = document.getElementById('password');

      if (!email.value.trim() || !password.value.trim()) {
        e.preventDefault();
        Swal.fire({
          icon: 'warning',
          title: 'Campos vacíos',
          text: 'Por favor completa todos los campos.',
          confirmButtonColor: '#05BEE9'
        });
        return;
      }

      if (!email.checkValidity()) {
        e.preventDefault();
        Swal.fire({
          icon: 'error',
          title: 'Correo inválido',
          text: 'Introduce un correo electrónico válido.',
          confirmButtonColor: '#05BEE9'
        });
        email.focus();
        return;
      }

      if (password.value.length < 6) {
        e.preventDefault();
        Swal.fire({
          icon: 'error',
          title: 'Contraseña muy corta',
          text: 'Debe contener al menos 6 caracteres.',
          confirmButtonColor: '#05BEE9'
        });
        password.focus();
        return;
      }
    });
  </script>
</body>
</html>
