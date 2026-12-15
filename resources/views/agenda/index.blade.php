@extends('layouts.admin')

@section('titulo', 'Agenda de citas | Nails Studio')

@section('contenido')

    <div class="titulo-pagina">
        <div>
            <span class="subtitulo">CONTROL DE CITAS</span>
            <h1>Agenda por manicurista</h1>
            <p>Consulta los horarios agendados de los clientes por cada manicurista y cancela citas cuando corresponda.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mensaje-exito" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="tarjeta agenda-filtros">
        <form action="{{ route('agenda.index') }}" method="GET" class="form-filtros-agenda">
            <div class="campo-filtro">
                <label for="filtro_manicurista_id">Manicurista</label>
                <select name="manicurista_id" id="filtro_manicurista_id">
                    <option value="">Todas las manicuristas</option>
                    @foreach ($manicuristas as $manicurista)
                        <option
                            value="{{ $manicurista->id }}"
                            {{ (string) $filtroManicurista === (string) $manicurista->id ? 'selected' : '' }}
                        >
                            {{ $manicurista->nombre }}{{ $manicurista->activa ? '' : ' (Inactiva)' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="campo-filtro">
                <label for="filtro_fecha">Fecha</label>
                <input
                    type="date"
                    name="fecha"
                    id="filtro_fecha"
                    value="{{ $filtroFecha }}"
                >
            </div>

            <div class="campo-filtro">
                <label for="filtro_estado">Estado</label>
                <select name="estado" id="filtro_estado">
                    <option value="activa" {{ $filtroEstado === 'activa' ? 'selected' : '' }}>Activas</option>
                    <option value="cancelada" {{ $filtroEstado === 'cancelada' ? 'selected' : '' }}>Canceladas</option>
                    <option value="todas" {{ $filtroEstado === 'todas' ? 'selected' : '' }}>Todas</option>
                </select>
            </div>

            <div class="acciones-filtro">
                <button type="submit" class="btn-principal">Filtrar</button>

                <a
                    href="{{ route('agenda.index', array_filter([
                        'manicurista_id' => $filtroManicurista,
                        'fecha' => now()->toDateString(),
                        'estado' => $filtroEstado,
                    ])) }}"
                    class="btn-secundario"
                >
                    Hoy
                </a>

                @if ($filtroManicurista || $filtroFecha || $filtroEstado !== 'activa')
                    <a href="{{ route('agenda.index') }}" class="btn-secundario">Limpiar</a>
                @endif
            </div>
        </form>
    </section>

    <section class="agenda-grupos">
        @forelse ($citasPorManicurista as $manicuristaId => $citasManicurista)
            @php
                $manicuristaActual = $citasManicurista->first()->manicurista;
            @endphp

            <article class="tarjeta agenda-manicurista">
                <div class="agenda-manicurista-cabecera">
                    <div class="agenda-manicurista-info">
                        <div class="avatar">
                            {{ mb_strtoupper(mb_substr($manicuristaActual->nombre, 0, 1)) }}
                        </div>
                        <div>
                            <h2>{{ $manicuristaActual->nombre }}</h2>
                            <p class="agenda-subdato">
                                {{ $citasManicurista->count() }}
                                {{ $citasManicurista->count() === 1 ? 'cita registrada' : 'citas registradas' }}
                            </p>
                        </div>
                    </div>

                    <span class="{{ $manicuristaActual->activa ? 'estado-activa' : 'estado-inactiva' }}">
                        {{ $manicuristaActual->activa ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>

                <div class="agenda-lista-citas">
                    @foreach ($citasManicurista as $cita)
                        <div class="agenda-cita-item {{ $cita->estado === 'cancelada' ? 'cita-cancelada' : '' }}">
                            <div class="agenda-cita-horario">
                                <span class="agenda-fecha">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                </span>
                                <strong class="agenda-hora">
                                    {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($cita->hora_fin)->format('h:i A') }}
                                </strong>
                                <span class="agenda-codigo">{{ $cita->codigo_reserva }}</span>
                            </div>

                            <div class="agenda-cita-detalle">
                                <h3>{{ $cita->servicio->nombre }}</h3>
                                <p>
                                    Duración: {{ $cita->duracion_minutos }} min
                                    &bull;
                                    Valor: ${{ number_format((float) $cita->precio, 0, ',', '.') }} COP
                                </p>
                                <p class="agenda-cliente">
                                    <strong>Cliente:</strong> {{ $cita->cliente_nombre }}
                                </p>
                                <p class="agenda-contacto">
                                    Celular: {{ $cita->cliente_celular }}
                                    &bull;
                                    Correo: {{ $cita->cliente_correo }}
                                </p>
                            </div>

                            <div class="agenda-cita-acciones">
                                <span class="{{ $cita->estado === 'activa' ? 'estado-activa' : 'estado-cancelada' }}">
                                    {{ $cita->estado === 'activa' ? 'Activa' : 'Cancelada' }}
                                </span>

                                @if ($cita->estado === 'activa')
                                    <form
                                        action="{{ route('agenda.cancelar', $cita) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Seguro que deseas cancelar esta cita? El horario volverá a estar disponible.');"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        @if ($filtroManicurista)
                                            <input type="hidden" name="manicurista_id" value="{{ $filtroManicurista }}">
                                        @endif
                                        @if ($filtroFecha)
                                            <input type="hidden" name="fecha" value="{{ $filtroFecha }}">
                                        @endif
                                        @if ($filtroEstado !== 'activa')
                                            <input type="hidden" name="estado" value="{{ $filtroEstado }}">
                                        @endif

                                        <button
                                            type="submit"
                                            class="btn-peligro"
                                            aria-label="Cancelar cita {{ $cita->codigo_reserva }} de {{ $cita->cliente_nombre }}"
                                        >
                                            Cancelar cita
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>
        @empty
            <div class="tarjeta">
                <p class="sin-registros">
                    No hay citas registradas para los filtros seleccionados.
                </p>
            </div>
        @endforelse
    </section>

@endsection
