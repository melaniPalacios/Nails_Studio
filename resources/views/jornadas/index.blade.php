@extends('layouts.admin')

@section('titulo', 'Jornadas laborales | Nails Studio')

@section('contenido')

<div class="titulo-pagina">
    <div>
        <span class="subtitulo">ORGANIZACIÓN DEL EQUIPO</span>
        <h1>Jornadas laborales</h1>
        <p>Configura los días y horarios de atención de cada manicurista.</p>
    </div>
</div>

@if (session('success'))
    <div class="mensaje-exito">
        {{ session('success') }}
    </div>
@endif

<div class="panel-equipo">

    {{-- FORMULARIO --}}
    <section class="tarjeta formulario-equipo">

        <h2>Asignar jornada</h2>

        <p class="descripcion">
            Selecciona una manicurista y establece su horario de trabajo.
        </p>

        @if ($manicuristas->isEmpty())
            <p class="sin-registros">
                Primero debes registrar una manicurista activa.
            </p>
        @else

            <form action="{{ route('jornadas.store') }}" method="POST">
                @csrf

                <label for="manicurista_id">Manicurista</label>

                <select name="manicurista_id" id="manicurista_id" required>
                    <option value="">Seleccionar manicurista</option>

                    @foreach ($manicuristas as $manicurista)
                        <option
                            value="{{ $manicurista->id }}"
                            {{ old('manicurista_id') == $manicurista->id ? 'selected' : '' }}
                        >
                            {{ $manicurista->nombre }}
                        </option>
                    @endforeach
                </select>

                @error('manicurista_id')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="dia_semana">Día de la semana</label>

                <select name="dia_semana" id="dia_semana" required>
                    <option value="">Seleccionar día</option>

                    @foreach ([
                        1 => 'Lunes',
                        2 => 'Martes',
                        3 => 'Miércoles',
                        4 => 'Jueves',
                        5 => 'Viernes',
                        6 => 'Sábado',
                        7 => 'Domingo'
                    ] as $numero => $dia)

                        <option
                            value="{{ $numero }}"
                            {{ old('dia_semana') == $numero ? 'selected' : '' }}
                        >
                            {{ $dia }}
                        </option>

                    @endforeach
                </select>

                @error('dia_semana')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="hora_inicio">Hora de inicio</label>

                <input
                    type="time"
                    name="hora_inicio"
                    id="hora_inicio"
                    value="{{ old('hora_inicio') }}"
                    required
                >

                @error('hora_inicio')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="hora_fin">Hora de finalización</label>

                <input
                    type="time"
                    name="hora_fin"
                    id="hora_fin"
                    value="{{ old('hora_fin') }}"
                    required
                >

                @error('hora_fin')
                    <p class="error">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-principal">
                    Registrar jornada
                </button>

            </form>

        @endif

    </section>

    {{-- LISTADO --}}
    <section class="tarjeta listado-equipo">

        <h2>Horarios registrados</h2>

        <p class="descripcion">
            Consulta las jornadas asignadas a cada integrante.
        </p>

        @forelse ($jornadas as $jornada)

            <div class="integrante">

                <div class="avatar">
                    {{ strtoupper(substr($jornada->manicurista->nombre, 0, 1)) }}
                </div>

                <div class="datos-integrante">

                    <h3>{{ $jornada->manicurista->nombre }}</h3>

                    <p>
                        {{ [
                            1 => 'Lunes',
                            2 => 'Martes',
                            3 => 'Miércoles',
                            4 => 'Jueves',
                            5 => 'Viernes',
                            6 => 'Sábado',
                            7 => 'Domingo'
                        ][$jornada->dia_semana] }}
                    </p>

                    <p>
                        {{ \Carbon\Carbon::parse($jornada->hora_inicio)->format('g:i A') }}
                        -
                        {{ \Carbon\Carbon::parse($jornada->hora_fin)->format('g:i A') }}
                    </p>

                </div>

                <span class="estado-activa">Registrada</span>

            </div>

        @empty

            <p class="sin-registros">
                Todavía no hay jornadas laborales registradas.
            </p>

        @endforelse

    </section>

</div>

@endsection