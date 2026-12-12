<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nails Studio | Servicios</title>
</head>
<body>

    <h1>Nuestros servicios</h1>
    <p>Descubre nuestros servicios de uñas.</p>

    @forelse ($servicios as $servicio)

        <div>
            <h2>{{ $servicio->nombre }}</h2>

            <p>{{ $servicio->descripcion }}</p>

            <p>
                Precio: ${{ number_format($servicio->precio, 0, ',', '.') }}
            </p>

            <p>
                Duración: {{ $servicio->duracion_minutos }} minutos
            </p>
        </div>

    @empty

        <p>Actualmente no hay servicios disponibles.</p>

    @endforelse

</body>
</html>