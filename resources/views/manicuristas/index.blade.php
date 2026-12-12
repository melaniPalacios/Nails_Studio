<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nails Studio | Manicuristas</title>
</head>
<body>

    <h1>Administración de manicuristas</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <h2>Registrar nueva manicurista</h2>

    <form action="{{ route('manicuristas.store') }}" method="POST">
        @csrf

        <label>Nombre completo:</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" required>

        @error('nombre')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Celular:</label>
        <input type="text" name="celular" value="{{ old('celular') }}" required>

        @error('celular')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Correo electrónico:</label>
        <input type="email" name="correo" value="{{ old('correo') }}" required>

        @error('correo')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Registrar manicurista</button>
    </form>

    <hr>

    <h2>Manicuristas registradas</h2>

    @forelse ($manicuristas as $manicurista)

        <div>
            <h3>{{ $manicurista->nombre }}</h3>
            <p>Celular: {{ $manicurista->celular }}</p>
            <p>Correo: {{ $manicurista->correo }}</p>
            <p>Estado: {{ $manicurista->activa ? 'Activa' : 'Inactiva' }}</p>
        </div>

    @empty
        <p>No hay manicuristas registradas.</p>
    @endforelse

</body>
</html>