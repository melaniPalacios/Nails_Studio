<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nails Studio | Belleza y cuidado</title>

    <link rel="stylesheet" href="{{ asset('css/paleta.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--crema);
            color: var(--marron);
        }

        header {
            background: var(--blanco);
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--beige);
        }

        .logo {
            color: var(--dorado);
            font-size: 25px;
            letter-spacing: 3px;
            font-weight: bold;
            text-decoration: none;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        nav a {
            text-decoration: none;
            color: var(--marron);
            font-size: 14px;
        }

        nav a:hover {
            color: var(--dorado);
        }

        nav a.nav-reservar {
            background: var(--dorado);
            color: var(--blanco);
            padding: 10px 18px;
            border-radius: 4px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a.nav-reservar:hover {
            background: var(--marron);
            color: var(--blanco);
        }

        .hero {
            text-align: center;
            padding: 95px 20px;
            background: var(--beige);
        }

        .hero h1 {
            font-size: 43px;
            margin-bottom: 18px;
            font-weight: normal;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.7;
            max-width: 600px;
            margin: auto;
        }

        .hero-acciones {
            margin-top: 28px;
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .boton {
            display: inline-block;
            padding: 14px 30px;
            background: var(--dorado);
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: 0.3s;
        }

        .boton:hover {
            background: var(--marron);
        }

        .boton-secundario {
            display: inline-block;
            padding: 14px 30px;
            background: var(--blanco);
            color: var(--marron);
            border: 1px solid var(--dorado);
            text-decoration: none;
            border-radius: 4px;
            transition: 0.3s;
        }

        .boton-secundario:hover {
            background: var(--marron);
            border-color: var(--marron);
            color: var(--blanco);
        }

        .servicios {
            padding: 70px 8%;
            text-align: center;
        }

        .servicios h2 {
            font-size: 32px;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .subtitulo {
            color: #8B7968;
            margin-bottom: 40px;
        }

        .contenedor-servicios {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .tarjeta {
            background: var(--blanco);
            padding: 30px 22px;
            border: 1px solid var(--beige);
            border-radius: 8px;
            text-align: left;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .tarjeta:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(81, 66, 56, 0.08);
        }

        .numero {
            color: var(--dorado);
            font-size: 13px;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }

        .tarjeta h3 {
            font-size: 19px;
            margin-bottom: 12px;
        }

        .descripcion {
            color: var(--descripcion);
            font-size: 14px;
            line-height: 1.6;
            min-height: 42px;
        }

        .tarjeta-pie {
            margin-top: 20px;
        }

        .precio {
            color: var(--dorado);
            font-size: 22px;
            font-weight: bold;
        }

        .duracion {
            font-size: 13px;
            color: #8B7968;
            margin-top: 6px;
        }

        .boton-tarjeta {
            display: block;
            width: 100%;
            margin-top: 18px;
            padding: 12px 16px;
            background: var(--dorado);
            color: var(--blanco);
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border-radius: 6px;
            transition: 0.3s;
        }

        .boton-tarjeta:hover {
            background: var(--marron);
        }

        .sin-servicios {
            background: white;
            padding: 30px;
            border-radius: 8px;
        }

        footer {
            background: var(--marron);
            color: white;
            text-align: center;
            padding: 30px 15px;
            font-size: 14px;
        }

        footer a {
            display: inline-block;
            margin-top: 14px;
            color: var(--crema);
            text-underline-offset: 3px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 18px;
            }

            nav {
                gap: 14px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav a {
                font-size: 13px;
            }

            .hero {
                padding: 70px 20px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .servicios {
                padding: 50px 6%;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="{{ route('inicio') }}" class="logo">NAILS STUDIO</a>

        <nav>
            <a href="{{ route('inicio') }}#inicio">Inicio</a>
            <a href="{{ route('servicios.index') }}#servicios">Servicios</a>
            <a href="{{ route('citas.create') }}" class="nav-reservar">Agendar cita</a>
        </nav>
    </header>

    <section class="hero" id="inicio">
        <h1>La belleza está en cada detalle</h1>

        <p>
            En Nails Studio cuidamos cada detalle para que tus uñas
            luzcan hermosas. Descubre nuestros servicios y encuentra
            el estilo perfecto para ti.
        </p>

        <div class="hero-acciones">
            <a href="{{ route('servicios.index') }}#servicios" class="boton-secundario">
                Descubrir servicios
            </a>
            <a href="{{ route('citas.create') }}" class="boton">
                Agendar cita
            </a>
        </div>
    </section>

    <section class="servicios" id="servicios">

        <h2>Nuestros servicios</h2>

        <p class="subtitulo">
            Conoce nuestros tratamientos y precios.
        </p>

        <div class="contenedor-servicios">

            @forelse ($servicios as $servicio)

                <article class="tarjeta">
                    <div>
                        <div class="numero">NAILS STUDIO</div>

                        <h3>{{ $servicio->nombre }}</h3>

                        <p class="descripcion">
                            {{ $servicio->descripcion ?: 'Un servicio pensado para el cuidado y la belleza de tus uñas.' }}
                        </p>
                    </div>

                    <div class="tarjeta-pie">
                        <p class="precio">
                            ${{ number_format($servicio->precio, 0, ',', '.') }}
                        </p>

                        <p class="duracion">
                            Duración: {{ $servicio->duracion_minutos }} minutos
                        </p>

                        <a href="{{ route('citas.create', ['servicio_id' => $servicio->id]) }}" class="boton-tarjeta">
                            Reservar este servicio
                        </a>
                    </div>
                </article>

            @empty

                <div class="sin-servicios">
                    <p>Actualmente no hay servicios disponibles.</p>
                </div>

            @endforelse

        </div>

    </section>

    <footer>
        <p>NAILS STUDIO</p>
        <p>Belleza, cuidado y elegancia.</p>
        <p>&copy; {{ date('Y') }} Nails Studio. Todos los derechos reservados.</p>
        <a href="{{ route('login') }}">Acceso administrativo</a>
    </footer>

</body>
</html>
