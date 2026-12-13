<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar Cita | Nails Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-rose-50/50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-rose-100 sticky top-0 z-10">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="text-lg sm:text-xl font-bold tracking-tight text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 rounded">
                Nails Studio
            </a>
            <a href="{{ url('/') }}" class="text-sm font-medium text-slate-600 hover:text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 rounded px-2 py-1">
                ← Ver catálogo
            </a>
        </div>
    </header>

    <main class="max-w-4xl w-full mx-auto px-4 py-6 sm:py-8 flex-1">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Agenda tu cita</h1>
            <p class="text-sm sm:text-base text-slate-600 mt-1">
                Elige el servicio, tu manicurista preferida y el horario disponible en tiempo real.
            </p>
        </div>

        @if ($alertaServicio)
            <div role="alert" class="mb-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                {{ $alertaServicio }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold mb-1">Revisa los siguientes datos antes de continuar:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="alerta-dinamica" role="alert" class="hidden mb-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900"></div>

        @if ($servicios->isEmpty() || $manicuristas->isEmpty())
            <div class="bg-white rounded-2xl border border-rose-100 p-6 text-center shadow-sm">
                <p class="text-slate-700 font-medium">
                    En este momento no hay servicios o manicuristas disponibles para agendar en línea.
                </p>
                <a href="{{ url('/') }}" class="inline-block mt-4 text-sm font-semibold text-rose-700 hover:underline">
                    Volver al inicio
                </a>
            </div>
        @else
            <form id="form-reserva" action="{{ route('citas.store') }}" method="POST" novalidate class="space-y-6">
                @csrf

                <!-- PASO 1: Servicio -->
                <section class="bg-white rounded-2xl border border-rose-100 p-4 sm:p-6 shadow-sm">
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 mb-3">
                        1. Selecciona el servicio
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Servicios disponibles">
                        @php
                            $servicioSeleccionado = old('servicio_id', $servicioPreseleccionado);
                        @endphp
                        @foreach ($servicios as $servicio)
                            <label class="cursor-pointer block">
                                <input
                                    type="radio"
                                    name="servicio_id"
                                    value="{{ $servicio->id }}"
                                    data-nombre="{{ $servicio->nombre }}"
                                    data-precio="{{ number_format((int) $servicio->precio, 0, ',', '.') }}"
                                    data-duracion="{{ $servicio->duracion_minutos }}"
                                    class="peer sr-only"
                                    {{ (string) $servicioSeleccionado === (string) $servicio->id ? 'checked' : '' }}
                                    required
                                >
                                <div class="h-full rounded-xl border border-slate-200 p-4 transition peer-checked:border-rose-600 peer-checked:bg-rose-50/70 peer-focus-visible:ring-2 peer-focus-visible:ring-rose-500 hover:border-rose-300">
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="font-semibold text-slate-900 text-sm sm:text-base">{{ $servicio->nombre }}</span>
                                        <span class="shrink-0 text-xs font-medium bg-slate-100 text-slate-700 px-2 py-0.5 rounded-full">
                                            {{ $servicio->duracion_minutos }} min
                                        </span>
                                    </div>
                                    @if ($servicio->descripcion)
                                        <p class="text-xs sm:text-sm text-slate-600 mt-1.5">{{ $servicio->descripcion }}</p>
                                    @endif
                                    <p class="text-sm sm:text-base font-bold text-rose-700 mt-3">
                                        ${{ number_format((int) $servicio->precio, 0, ',', '.') }} COP
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>

                <!-- PASO 2: Manicurista -->
                <section class="bg-white rounded-2xl border border-rose-100 p-4 sm:p-6 shadow-sm">
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 mb-3">
                        2. Elige tu manicurista
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3" role="radiogroup" aria-label="Manicuristas activas">
                        @foreach ($manicuristas as $manicurista)
                            <label class="cursor-pointer block">
                                <input
                                    type="radio"
                                    name="manicurista_id"
                                    value="{{ $manicurista->id }}"
                                    data-nombre="{{ $manicurista->nombre }}"
                                    class="peer sr-only"
                                    {{ (string) old('manicurista_id') === (string) $manicurista->id ? 'checked' : '' }}
                                    required
                                >
                                <div class="rounded-xl border border-slate-200 p-3.5 transition peer-checked:border-rose-600 peer-checked:bg-rose-50/70 peer-focus-visible:ring-2 peer-focus-visible:ring-rose-500 hover:border-rose-300 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-rose-100 text-rose-700 font-bold flex items-center justify-center shrink-0 text-sm">
                                        {{ mb_strtoupper(mb_substr($manicurista->nombre, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-slate-900 text-sm sm:text-base">{{ $manicurista->nombre }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>

                <!-- PASO 3: Fecha y bloques libres -->
                <section class="bg-white rounded-2xl border border-rose-100 p-4 sm:p-6 shadow-sm">
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 mb-3">
                        3. Selecciona fecha y horario disponible
                    </h2>
                    <div class="max-w-xs mb-4">
                        <label for="fecha" class="block text-sm font-medium text-slate-700 mb-1">
                            Fecha de la cita
                        </label>
                        <input
                            type="date"
                            id="fecha"
                            name="fecha"
                            min="{{ $hoy }}"
                            value="{{ old('fecha', $hoy) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm sm:text-base focus:border-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500"
                        >
                    </div>

                    <input type="hidden" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio') }}">

                    <div>
                        <p class="text-sm font-medium text-slate-700 mb-2">Bloques horarios libres</p>
                        <div id="contenedor-bloques" class="text-sm text-slate-500 bg-slate-50 rounded-xl p-4 border border-slate-200">
                            Selecciona un servicio, una manicurista y una fecha para ver los horarios disponibles.
                        </div>
                    </div>
                </section>

                <!-- PASO 4: Datos de contacto -->
                <section id="seccion-contacto" class="bg-white rounded-2xl border border-rose-100 p-4 sm:p-6 shadow-sm">
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 mb-1">
                        4. Tus datos de contacto
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mb-4">
                        Todos los campos son obligatorios para identificar tu reserva.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="cliente_nombre" class="block text-sm font-medium text-slate-700 mb-1">
                                Nombre completo
                            </label>
                            <input
                                type="text"
                                id="cliente_nombre"
                                name="cliente_nombre"
                                value="{{ old('cliente_nombre') }}"
                                placeholder="Ej. Camila Restrepo"
                                required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500"
                            >
                            <p id="error-nombre" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>

                        <div>
                            <label for="cliente_celular" class="block text-sm font-medium text-slate-700 mb-1">
                                Celular
                            </label>
                            <input
                                type="tel"
                                id="cliente_celular"
                                name="cliente_celular"
                                value="{{ old('cliente_celular') }}"
                                placeholder="Ej. 3104567890"
                                required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500"
                            >
                            <p id="error-celular" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>

                        <div>
                            <label for="cliente_correo" class="block text-sm font-medium text-slate-700 mb-1">
                                Correo electrónico
                            </label>
                            <input
                                type="email"
                                id="cliente_correo"
                                name="cliente_correo"
                                value="{{ old('cliente_correo') }}"
                                placeholder="Ej. camila@correo.com"
                                required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500"
                            >
                            <p id="error-correo" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button
                            type="button"
                            id="btn-ver-resumen"
                            class="w-full sm:w-auto rounded-xl bg-rose-600 px-6 py-3 text-sm sm:text-base font-semibold text-white shadow-sm hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 transition"
                        >
                            Revisar resumen de la cita
                        </button>
                    </div>
                </section>

                <!-- PASO 5: Resumen previo antes de confirmar (PBI-11) -->
                <section id="seccion-resumen" class="hidden bg-white rounded-2xl border-2 border-rose-500 p-4 sm:p-6 shadow-md">
                    <h2 class="text-lg font-bold text-slate-900 mb-1">
                        Resumen previo de tu reserva
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mb-4">
                        Verifica que todos los datos sean correctos antes de confirmar tu cita.
                    </p>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm bg-rose-50/60 rounded-xl p-4 border border-rose-100">
                        <div>
                            <dt class="text-slate-500">Servicio</dt>
                            <dd id="res-servicio" class="font-semibold text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Precio y duración</dt>
                            <dd id="res-precio-duracion" class="font-semibold text-rose-700"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Manicurista</dt>
                            <dd id="res-manicurista" class="font-semibold text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Fecha y horario</dt>
                            <dd id="res-fecha-hora" class="font-semibold text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Cliente</dt>
                            <dd id="res-nombre" class="font-semibold text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Contacto</dt>
                            <dd id="res-contacto" class="font-semibold text-slate-900"></dd>
                        </div>
                    </dl>

                    <div class="mt-5 flex flex-col-reverse sm:flex-row sm:justify-between gap-3">
                        <button
                            type="button"
                            id="btn-corregir"
                            class="w-full sm:w-auto rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-rose-500"
                        >
                            ← Volver y corregir datos
                        </button>
                        <button
                            type="submit"
                            id="btn-confirmar"
                            class="w-full sm:w-auto rounded-xl bg-emerald-600 px-6 py-3 text-sm sm:text-base font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition"
                        >
                            Confirmar reserva
                        </button>
                    </div>
                </section>
            </form>
        @endif
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const urlDisponibilidad = @json(route('citas.disponibilidad'));
            const fechaMinima = @json($hoy);

            const radiosServicio = document.querySelectorAll('input[name="servicio_id"]');
            const radiosManicurista = document.querySelectorAll('input[name="manicurista_id"]');
            const inputFecha = document.getElementById('fecha');
            const inputHoraInicio = document.getElementById('hora_inicio');
            const contenedorBloques = document.getElementById('contenedor-bloques');
            const alertaDinamica = document.getElementById('alerta-dinamica');

            const seccionResumen = document.getElementById('seccion-resumen');
            const btnVerResumen = document.getElementById('btn-ver-resumen');
            const btnCorregir = document.getElementById('btn-corregir');

            let etiquetaBloqueSeleccionado = '';

            function mostrarAlerta(mensaje) {
                if (!mensaje) {
                    alertaDinamica.classList.add('hidden');
                    alertaDinamica.textContent = '';
                    return;
                }
                alertaDinamica.textContent = mensaje;
                alertaDinamica.classList.remove('hidden');
            }

            function ocultarResumen() {
                seccionResumen.classList.add('hidden');
            }

            function obtenerRadioSeleccionado(nodeList) {
                return Array.from(nodeList).find(r => r.checked) || null;
            }

            async function cargarBloques() {
                ocultarResumen();
                const servicio = obtenerRadioSeleccionado(radiosServicio);
                const manicurista = obtenerRadioSeleccionado(radiosManicurista);
                const fecha = inputFecha ? inputFecha.value : '';

                if (!servicio || !manicurista || !fecha) {
                    contenedorBloques.innerHTML = 'Selecciona un servicio, una manicurista y una fecha para ver los horarios disponibles.';
                    return;
                }

                if (fecha < fechaMinima) {
                    inputFecha.value = fechaMinima;
                    mostrarAlerta('No es posible seleccionar fechas anteriores al día actual.');
                    return;
                }

                contenedorBloques.innerHTML = 'Consultando horarios libres...';

                try {
                    const params = new URLSearchParams({
                        servicio_id: servicio.value,
                        manicurista_id: manicurista.value,
                        fecha: fecha
                    });

                    const response = await fetch(`${urlDisponibilidad}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });

                    if (!response.ok) {
                        contenedorBloques.innerHTML = 'No se pudieron consultar los horarios para esa fecha.';
                        return;
                    }

                    const data = await response.json();
                    const bloques = data.bloques || [];
                    const horaPrevia = inputHoraInicio.value;

                    if (bloques.length === 0) {
                        inputHoraInicio.value = '';
                        etiquetaBloqueSeleccionado = '';
                        contenedorBloques.innerHTML = '<span class="text-slate-600 font-medium">No hay bloques libres para esta manicurista en la fecha elegida. Prueba otro día u otra profesional.</span>';
                        return;
                    }

                    // PBI-15 CA-3: Si había una hora elegida y dejó de estar disponible, avisar y limpiar
                    const sigueDisponible = bloques.some(b => b.hora_inicio === horaPrevia);
                    if (horaPrevia && !sigueDisponible) {
                        inputHoraInicio.value = '';
                        etiquetaBloqueSeleccionado = '';
                        mostrarAlerta('El bloque horario que habías seleccionado dejó de estar disponible. Por favor elige otro.');
                    } else {
                        mostrarAlerta('');
                    }

                    const grid = document.createElement('div');
                    grid.className = 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5';

                    bloques.forEach(bloque => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.textContent = bloque.etiqueta;
                        btn.dataset.hora = bloque.hora_inicio;

                        const activo = inputHoraInicio.value === bloque.hora_inicio;
                        if (activo) {
                            etiquetaBloqueSeleccionado = bloque.etiqueta;
                        }

                        btn.className = activo
                            ? 'rounded-xl border-2 border-rose-600 bg-rose-600 text-white px-3 py-2.5 text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-rose-500'
                            : 'rounded-xl border border-slate-300 bg-white text-slate-800 px-3 py-2.5 text-xs sm:text-sm font-medium hover:border-rose-500 hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-500';

                        btn.addEventListener('click', () => {
                            inputHoraInicio.value = bloque.hora_inicio;
                            etiquetaBloqueSeleccionado = bloque.etiqueta;
                            ocultarResumen();
                            mostrarAlerta('');

                            grid.querySelectorAll('button').forEach(b => {
                                b.className = 'rounded-xl border border-slate-300 bg-white text-slate-800 px-3 py-2.5 text-xs sm:text-sm font-medium hover:border-rose-500 hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-500';
                            });
                            btn.className = 'rounded-xl border-2 border-rose-600 bg-rose-600 text-white px-3 py-2.5 text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-rose-500';
                        });

                        grid.appendChild(btn);
                    });

                    contenedorBloques.innerHTML = '';
                    contenedorBloques.appendChild(grid);
                } catch (error) {
                    contenedorBloques.innerHTML = 'Ocurrió un error al cargar la disponibilidad. Intenta nuevamente.';
                }
            }

            radiosServicio.forEach(r => r.addEventListener('change', cargarBloques));
            radiosManicurista.forEach(r => r.addEventListener('change', cargarBloques));
            if (inputFecha) {
                inputFecha.addEventListener('change', cargarBloques);
            }

            // Validar campos y mostrar resumen previo (PBI-09, PBI-10, PBI-11)
            if (btnVerResumen) {
                btnVerResumen.addEventListener('click', () => {
                    const servicio = obtenerRadioSeleccionado(radiosServicio);
                    const manicurista = obtenerRadioSeleccionado(radiosManicurista);
                    const fecha = inputFecha.value;
                    const hora = inputHoraInicio.value;

                    const nombreInput = document.getElementById('cliente_nombre');
                    const celularInput = document.getElementById('cliente_celular');
                    const correoInput = document.getElementById('cliente_correo');

                    const errNombre = document.getElementById('error-nombre');
                    const errCelular = document.getElementById('error-celular');
                    const errCorreo = document.getElementById('error-correo');

                    [errNombre, errCelular, errCorreo].forEach(el => {
                        el.classList.add('hidden');
                        el.textContent = '';
                    });

                    if (!servicio || !manicurista || !fecha || !hora) {
                        mostrarAlerta('Selecciona servicio, manicurista, fecha y un bloque horario libre antes de continuar.');
                        alertaDinamica.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return;
                    }

                    let valido = true;
                    const nombre = nombreInput.value.trim();
                    const celular = celularInput.value.trim();
                    const correo = correoInput.value.trim();

                    if (nombre.length < 3) {
                        errNombre.textContent = 'Ingresa tu nombre completo (mínimo 3 caracteres).';
                        errNombre.classList.remove('hidden');
                        valido = false;
                    }

                    if (!/^[0-9+\s\-]{7,20}$/.test(celular)) {
                        errCelular.textContent = 'Ingresa un número de celular válido (7 a 20 dígitos).';
                        errCelular.classList.remove('hidden');
                        valido = false;
                    }

                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
                        errCorreo.textContent = 'Ingresa un correo electrónico con formato válido.';
                        errCorreo.classList.remove('hidden');
                        valido = false;
                    }

                    if (!valido) {
                        return;
                    }

                    mostrarAlerta('');

                    document.getElementById('res-servicio').textContent = servicio.dataset.nombre;
                    document.getElementById('res-precio-duracion').textContent =
                        `$${servicio.dataset.precio} COP • ${servicio.dataset.duracion} minutos`;
                    document.getElementById('res-manicurista').textContent = manicurista.dataset.nombre;
                    document.getElementById('res-fecha-hora').textContent =
                        `${fecha} (${etiquetaBloqueSeleccionado || hora})`;
                    document.getElementById('res-nombre').textContent = nombre;
                    document.getElementById('res-contacto').textContent = `${celular} • ${correo}`;

                    seccionResumen.classList.remove('hidden');
                    seccionResumen.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            }

            if (btnCorregir) {
                btnCorregir.addEventListener('click', () => {
                    ocultarResumen();
                    document.getElementById('seccion-contacto').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            }

            // Cargar bloques al abrir si ya hay selección previa (ej. preselección desde catálogo o old())
            cargarBloques();
        });
    </script>
</body>
</html>
