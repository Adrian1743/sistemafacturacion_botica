<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · {{ config('farmacia.nombre_negocio') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-dark bg-success mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral">
                ☰ Menú
            </button>
            <a class="navbar-brand mb-0 fw-semibold" href="{{ auth()->check() ? route('inicio') : route('login') }}">
                {{ config('farmacia.nombre_negocio') }} · @yield('titulo', 'Inicio')
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <a class="nav-link text-white {{ request()->routeIs('acerca') ? 'fw-bold text-decoration-underline' : '' }}" href="{{ route('acerca') }}">Acerca de</a>

            @auth
                <div class="dropdown">
                    <a class="btn btn-sm btn-light dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Mi perfil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger">Cerrar sesión</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Iniciar sesión</a>
                <a class="btn btn-sm btn-light" href="{{ route('register') }}">Registrarse</a>
            @endauth
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="menuLateral" aria-labelledby="menuLateralLabel">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title" id="menuLateralLabel">{{ config('farmacia.nombre_negocio') }}</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <ul class="nav nav-pills flex-column gap-1">
            @auth
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('inicio') ? 'active bg-success' : '' }}" href="{{ route('inicio') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('clientes.*') ? 'active bg-success' : '' }}" href="{{ route('clientes.index') }}">Clientes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('proveedores.*') ? 'active bg-success' : '' }}" href="{{ route('proveedores.index') }}">Proveedores</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('articulos.*') ? 'active bg-success' : '' }}" href="{{ route('articulos.index') }}">Artículos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('facturas.*') ? 'active bg-success' : '' }}" href="{{ route('facturas.index') }}">Facturación</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('devoluciones.*') ? 'active bg-success' : '' }}" href="{{ route('devoluciones.index') }}">Devoluciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('consultas.*') ? 'active bg-success' : '' }}" href="{{ route('consultas.index') }}">Consultas</a>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('login') }}">Iniciar sesión</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('register') }}">Registrarse</a>
                </li>
            @endauth
        </ul>

        <div class="small text-secondary border-top border-secondary pt-3">
            Panel de navegación · {{ config('farmacia.nombre_negocio') }}
        </div>
    </div>
</div>

<main class="container pb-5 flex-grow-1">
    @if (session('ok'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('ok') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('contenido')
</main>

<footer class="bg-white border-top py-3 d-print-none">
    <div class="container d-flex flex-column flex-md-row justify-content-between small text-muted">
        <span>© {{ date('Y') }} {{ config('farmacia.nombre_negocio') }} · Todos los derechos reservados.</span>
        <span>
            Desarrollado por {{ collect(config('farmacia.autores'))->pluck('nombre')->join(', ', ' y ') }} ·
            <a href="{{ route('acerca') }}">Acerca de</a>
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>