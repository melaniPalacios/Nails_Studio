<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Administración | Nails Studio')</title>

    <link rel="stylesheet" href="{{ asset('css/nails.css') }}">
</head>
<body>

    <header class="encabezado-admin">
        <div class="contenedor-encabezado">
            <div>
                <h2>Nails Studio</h2>
                <p>Panel de administración</p>
            </div>

            <nav class="nav-admin" aria-label="Navegación privada del panel">
                <a
                    href="{{ route('manicuristas.index') }}"
                    class="{{ request()->routeIs('manicuristas.*') ? 'activo' : '' }}"
                >
                    Equipo
                </a>
                <a
                    href="{{ route('jornadas.index') }}"
                    class="{{ request()->routeIs('jornadas.*') ? 'activo' : '' }}"
                >
                    Jornadas
                </a>
                <a
                    href="{{ route('agenda.index') }}"
                    class="{{ request()->routeIs('agenda.*') ? 'activo' : '' }}"
                >
                    Agenda
                </a>
                <span class="etiqueta-admin">{{ auth()->user()?->name ?? 'Administración' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="form-logout">
                    @csrf
                    <button type="submit" class="btn-secundario btn-logout">
                        Cerrar sesión
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="contenedor-admin">
        @yield('contenido')
    </main>

    <footer class="pie-admin">
        <p>© {{ date('Y') }} Nails Studio</p>
    </footer>

</body>
</html>