<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso administrativo | Nails Studio</title>
    <link rel="stylesheet" href="{{ asset('css/nails.css') }}">
</head>
<body class="pagina-login">

    <main class="login-contenedor">
        <section class="tarjeta login-tarjeta">
            <div class="login-cabecera">
                <span class="subtitulo">PANEL PRIVADO</span>
                <h1>Nails Studio</h1>
                <p class="descripcion">Ingresa tus credenciales para administrar el equipo, las jornadas y la agenda de citas.</p>
            </div>

            @if (session('status'))
                <div class="mensaje-exito" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="formulario-equipo">
                @csrf

                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Correo de administración"
                    autocomplete="email"
                    required
                    autofocus
                >
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="password">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label class="login-recordar" for="remember">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span>Mantener sesión iniciada</span>
                </label>

                <button type="submit" class="btn-principal">
                    Ingresar al panel
                </button>
            </form>
        </section>
    </main>

</body>
</html>
