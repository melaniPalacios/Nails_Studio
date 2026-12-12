<?php

namespace App\Http\Controllers;

use App\Services\AgendaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use RuntimeException;

class CitaController extends Controller
{
    public function __construct(private AgendaService $agendaService)
    {
    }

    public function disponibilidad(Request $request): JsonResponse
    {
        $validados = $request->validate([
            'manicurista_id' => ['required', 'integer', 'exists:manicuristas,id'],
            'servicio_id' => ['required', 'integer', 'exists:servicios,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $bloques = $this->agendaService->obtenerBloquesDisponibles(
            (int) $validados['manicurista_id'],
            (int) $validados['servicio_id'],
            $validados['fecha']
        );

        return response()->json([
            'fecha' => $validados['fecha'],
            'bloques' => $bloques,
        ]);
    }

    public function store(Request $request)
    {
        $validados = $request->validate([
            'servicio_id' => ['required', 'integer', 'exists:servicios,id'],
            'manicurista_id' => ['required', 'integer', 'exists:manicuristas,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'cliente_nombre' => ['required', 'string', 'min:3', 'max:120'],
            'cliente_celular' => ['required', 'string', 'regex:/^[0-9+\s\-]{7,20}$/'],
            'cliente_correo' => ['required', 'email', 'max:150'],
        ], [
            'cliente_nombre.required' => 'Ingresa tu nombre completo.',
            'cliente_celular.regex' => 'Ingresa un número de celular válido.',
            'cliente_correo.email' => 'Ingresa un correo electrónico válido.',
        ]);

        try {
            $cita = $this->agendaService->reservarCita($validados);

            if ($request->expectsJson()) {
                return response()->json([
                    'mensaje' => 'Cita agendada correctamente.',
                    'cita' => $cita->load(['servicio', 'manicurista']),
                ], 201);
            }

            if (Route::has('citas.comprobante')) {
                return redirect()
                    ->route('citas.comprobante', $cita->codigo_reserva)
                    ->with('success', '¡Tu cita ha sido confirmada!');
            }

            return back()
                ->with('success', '¡Cita confirmada! Código: ' . $cita->codigo_reserva)
                ->with('cita_creada', $cita);
        } catch (InvalidArgumentException | RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()
                ->withInput()
                ->withErrors(['hora_inicio' => $e->getMessage()]);
        }
    }
}
