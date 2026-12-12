<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Manicurista;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class AgendaService
{
    /**
     * Intervalo en minutos entre cada inicio de bloque ofrecido al cliente.
     */
    private int $pasoMinutos = 30;

    /**
     * Calcula los bloques horarios libres para una manicurista, servicio y fecha.
     */
    public function obtenerBloquesDisponibles(int $manicuristaId, int $servicioId, string $fecha): array
    {
        $fechaCarbon = Carbon::parse($fecha)->startOfDay();
        $hoy = now()->startOfDay();

        if ($fechaCarbon->lt($hoy)) {
            return [];
        }

        $servicio = Servicio::where('id', $servicioId)
            ->where('activo', true)
            ->first();

        $manicurista = Manicurista::where('id', $manicuristaId)
            ->where('activa', true)
            ->first();

        if (!$servicio || !$manicurista) {
            return [];
        }

        // Estándar ISO (1 = Lunes ... 7 = Domingo), alineado con JornadaLaboralController
        $diaSemana = $fechaCarbon->dayOfWeekIso;

        $jornadas = $manicurista->jornadas()
            ->where('dia_semana', $diaSemana)
            ->orderBy('hora_inicio')
            ->get();

        if ($jornadas->isEmpty()) {
            return [];
        }

        $citasActivas = Cita::where('manicurista_id', $manicurista->id)
            ->whereDate('fecha', $fechaCarbon->toDateString())
            ->where('estado', 'activa')
            ->get(['hora_inicio', 'hora_fin']);

        $duracion = (int) $servicio->duracion_minutos;
        $ahora = now();
        $bloquesDisponibles = [];

        foreach ($jornadas as $jornada) {
            $inicioTurno = Carbon::parse($fechaCarbon->toDateString() . ' ' . $jornada->hora_inicio);
            $finTurno = Carbon::parse($fechaCarbon->toDateString() . ' ' . $jornada->hora_fin);

            $cursor = $inicioTurno->copy();

            // Solo ofrece bloques cuya duración completa alcance a terminar antes del cierre
            while ($cursor->copy()->addMinutes($duracion)->lte($finTurno)) {
                $finBloque = $cursor->copy()->addMinutes($duracion);

                // Si la fecha consultada es hoy, oculta horas que ya pasaron
                if ($fechaCarbon->isSameDay($ahora) && $cursor->lte($ahora)) {
                    $cursor->addMinutes($this->pasoMinutos);
                    continue;
                }

                $hayCruce = $this->existeSuperposicion(
                    $cursor,
                    $finBloque,
                    $citasActivas,
                    $fechaCarbon->toDateString()
                );

                if (!$hayCruce) {
                    $bloquesDisponibles[] = [
                        'hora_inicio' => $cursor->format('H:i'),
                        'hora_fin' => $finBloque->format('H:i'),
                        'etiqueta' => $cursor->format('h:i A') . ' - ' . $finBloque->format('h:i A'),
                    ];
                }

                $cursor->addMinutes($this->pasoMinutos);
            }
        }

        return $bloquesDisponibles;
    }

    /**
     * Revalida disponibilidad en servidor y crea la cita bajo bloqueo transaccional
     * para impedir dobles reservas simultáneas.
     */
    public function reservarCita(array $datos): Cita
    {
        return DB::transaction(function () use ($datos) {
            // Bloqueo pesimista sobre la manicurista mientras se verifica y guarda
            $manicurista = Manicurista::where('id', $datos['manicurista_id'])
                ->where('activa', true)
                ->lockForUpdate()
                ->first();

            if (!$manicurista) {
                throw new InvalidArgumentException('La manicurista seleccionada no está disponible.');
            }

            $servicio = Servicio::where('id', $datos['servicio_id'])
                ->where('activo', true)
                ->first();

            if (!$servicio) {
                throw new InvalidArgumentException('El servicio seleccionado no está disponible.');
            }

            $fechaCarbon = Carbon::parse($datos['fecha'])->startOfDay();
            $inicioCita = Carbon::parse($fechaCarbon->toDateString() . ' ' . $datos['hora_inicio']);
            $duracion = (int) $servicio->duracion_minutos;
            $finCita = $inicioCita->copy()->addMinutes($duracion);

            if ($inicioCita->lte(now())) {
                throw new InvalidArgumentException('No es posible agendar en una fecha u hora que ya pasó.');
            }

            $diaSemana = $fechaCarbon->dayOfWeekIso;
            $jornadas = $manicurista->jornadas()
                ->where('dia_semana', $diaSemana)
                ->get();

            $cabeEnJornada = $jornadas->contains(function ($jornada) use ($fechaCarbon, $inicioCita, $finCita) {
                $inicioTurno = Carbon::parse($fechaCarbon->toDateString() . ' ' . $jornada->hora_inicio);
                $finTurno = Carbon::parse($fechaCarbon->toDateString() . ' ' . $jornada->hora_fin);

                return $inicioCita->gte($inicioTurno) && $finCita->lte($finTurno);
            });

            if (!$cabeEnJornada) {
                throw new InvalidArgumentException('El horario elegido excede la jornada laboral de la manicurista.');
            }

            $citasActivas = Cita::where('manicurista_id', $manicurista->id)
                ->whereDate('fecha', $fechaCarbon->toDateString())
                ->where('estado', 'activa')
                ->lockForUpdate()
                ->get(['hora_inicio', 'hora_fin']);

            if ($this->existeSuperposicion($inicioCita, $finCita, $citasActivas, $fechaCarbon->toDateString())) {
                throw new RuntimeException('Este horario acaba de ser ocupado por otro cliente. Elige otro bloque.');
            }

            return Cita::create([
                'codigo_reserva' => $this->generarCodigoReserva(),
                'servicio_id' => $servicio->id,
                'manicurista_id' => $manicurista->id,
                'fecha' => $fechaCarbon->toDateString(),
                'hora_inicio' => $inicioCita->format('H:i:s'),
                'hora_fin' => $finCita->format('H:i:s'),
                'precio' => $servicio->precio,
                'duracion_minutos' => $duracion,
                'cliente_nombre' => trim($datos['cliente_nombre']),
                'cliente_celular' => trim($datos['cliente_celular']),
                'cliente_correo' => trim($datos['cliente_correo']),
                'estado' => 'activa',
            ]);
        });
    }

    /**
     * Marca una cita como cancelada para liberar el bloque horario en la agenda pública (PBI-14 / CP-16).
     */
    public function cancelarCita(int $citaId): Cita
    {
        return DB::transaction(function () use ($citaId) {
            $cita = Cita::where('id', $citaId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cita->estado === 'cancelada') {
                return $cita;
            }

            $cita->update(['estado' => 'cancelada']);

            return $cita;
        });
    }

    /**
     * Detecta si [inicioPropuesto, finPropuesto) se solapa con alguna cita activa.
     * Permite citas pegadas exactas (ej. una acaba a las 10:00 y otra empieza a las 10:00).
     */
    private function existeSuperposicion(Carbon $inicioPropuesto, Carbon $finPropuesto, $citas, string $fechaStr): bool
    {
        foreach ($citas as $cita) {
            $inicioExistente = Carbon::parse($fechaStr . ' ' . $cita->hora_inicio);
            $finExistente = Carbon::parse($fechaStr . ' ' . $cita->hora_fin);

            if ($inicioPropuesto->lt($finExistente) && $finPropuesto->gt($inicioExistente)) {
                return true;
            }
        }

        return false;
    }

    private function generarCodigoReserva(): string
    {
        do {
            $codigo = 'NS-' . strtoupper(Str::random(6));
        } while (Cita::where('codigo_reserva', $codigo)->exists());

        return $codigo;
    }
}
