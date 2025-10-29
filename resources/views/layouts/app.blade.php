<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistema de Almacén')</title>

    <!-- Bootstrap, Font Awesome y SweetAlert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* ======== NAVBAR GENERAL ======== */
        .navbar-custom {
            background: #ffffff;
            border-bottom: 4px solid #05BEE9;
            padding: 0.8rem 2rem 0;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            flex-direction: column;
        }

        .navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: #073673;
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            height: 55px;
            margin-right: 10px;
        }

        .nav-user {
            color: #073673;
            font-weight: 600;
        }

        .btn-darkmode {
            border: none;
            background: transparent;
            font-size: 1.2rem;
            color: #073673;
            margin-right: 15px;
            cursor: pointer;
        }

        .btn-darkmode:hover {
            color: #0b5ed7;
        }

        .logout-icon {
            color: crimson;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .logout-icon:hover {
            transform: rotate(15deg);
        }

        /* ======== MENÚ DE ICONOS CENTRADO ======== */
        .menu-icons {
            display: flex;
            justify-content: center;
            gap: 60px;
            padding: 0.8rem 0;
            border-top: 2px solid #eaf6fb;
        }

        .menu-icons a {
            text-decoration: none;
            color: #073673;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
        }

        .menu-icons a:hover {
            transform: translateY(-6px);
            color: #0b5ed7;
        }

        .menu-icons i {
            display: block;
            font-size: 1.8rem;
            margin-bottom: 4px;
        }

        /* ======== CONTENIDO ======== */
        main {
            padding: 2rem;
        }

        /* ======== MODO OSCURO ======== */
        body.dark-mode {
            background: #121212;
            color: white;
        }

        body.dark-mode .navbar-custom {
            background: #1c1c1c;
            border-bottom-color: white;
            box-shadow: none;
        }

        body.dark-mode .navbar-brand,
        body.dark-mode .nav-user,
        body.dark-mode .menu-icons a {
            color: white;
        }

        body.dark-mode .menu-icons a:hover {
            color: #05BEE9;
        }

        body.dark-mode .menu-icons {
            border-color: #333;
        }
    </style>
</head>
<body>

<!-- ======== NAVBAR CON LOGO, USUARIO Y MENÚ DE ICONOS ======== -->
<nav class="navbar navbar-custom">
    <div class="navbar-top">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Empresa">
            OME 
        </a>

        <div class="d-flex align-items-center">
            <button class="btn-darkmode" onclick="toggleDarkMode()" title="Modo oscuro">
                <i class="fa-solid fa-moon"></i>
            </button>

            <span class="nav-user me-3">
                <i class="fa-solid fa-user"></i> {{ Auth::user()->name ?? 'Invitado' }}
            </span>

            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <i class="fa-solid fa-right-from-bracket logout-icon fa-lg" title="Cerrar sesión"
                   onclick="document.getElementById('logoutForm').submit()"></i>
            </form>
        </div>
    </div>

    <!-- Menú inferior de iconos -->
    <div class="menu-icons">
        <a href="{{ route('entradas.index') }}">
            <i class="fa-solid fa-box"></i>
            <span>Entradas</span>
        </a>
        <a href="{{ route('salidas.index') }}">
            <i class="fa-solid fa-truck-arrow-right"></i>
            <span>Salidas</span>
        </a>
        <a href="{{ route('catalogo.amarilla') }}">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Catálogos</span>
        </a>
        <a href="{{ route('kardex.index') }}">
            <i class="fa-solid fa-clipboard-list"></i>
            <span>Kardex</span>
        </a>
    </div>
</nav>

<!-- ======== CONTENIDO ======== -->
<main class="container">
    @yield('content')
</main>

<!-- ======== SCRIPTS ======== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleDarkMode() {
        document.body.classList.toggle("dark-mode");
    }
</script>

</body>
</html>
