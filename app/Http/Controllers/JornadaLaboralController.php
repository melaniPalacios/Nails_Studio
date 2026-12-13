<?php

namespace App\Http\Controllers;

use App\Models\JornadaLaboral;
use App\Models\Manicurista;
use Illuminate\Http\Request;

class JornadaLaboralController extends Controller
{
    public function index(Request $request)
    {
        $manicuristas = Manicurista::where('activa', true)
            ->orderBy('nombre')
            ->get();

        $filtroManicurista = $request->filled('manicurista_id')
            ? (int) $request->query('manicurista_id')
            : null;

        $jornadas = JornadaLaboral::with('manicurista')
            ->when($filtroManicurista, fn ($query) => $query->where('manicurista_id', $filtroManicurista))
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        $jornadaEditando = $request->filled('editar')
            ? JornadaLaboral::find((int) $request->query('editar'))
            : null;

        return view('jornadas.index', compact(
            'manicuristas',
            'jornadas',
            'filtroManicurista',
            'jornadaEditando'
        ));
    }

    public function store(Request $request)
    {
        $datos = $this->validarDatosJornada($request);

        if ($this->hayCruceHorario(
            (int) $datos['manicurista_id'],
            (int) $datos['dia_semana'],
            $datos['hora_inicio'],
            $datos['hora_fin']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'hora_inicio' => 'Este horario se cruza con otra jornada de la manicurista.',
                ]);
        }

        JornadaLaboral::create($datos);

        return redirect()
            ->route('jornadas.index')
            ->with('success', 'Jornada laboral registrada correctamente.');
    }

    /**
     * Actualiza una jornada laboral validando rango válido y sin cruces con otras jornadas.
     */
    public function update(Request $request, JornadaLaboral $jornada)
    {
        $datos = $this->validarDatosJornada($request);

        if ($this->hayCruceHorario(
            (int) $datos['manicurista_id'],
            (int) $datos['dia_semana'],
            $datos['hora_inicio'],
            $datos['hora_fin'],
            $jornada->id
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'hora_inicio' => 'Este horario se cruza con otra jornada de la manicurista.',
                ]);
        }

        $jornada->update($datos);

        return redirect()
            ->route('jornadas.index')
            ->with('success', 'Jornada laboral actualizada correctamente.');
    }

    /**
     * Elimina una jornada laboral existente.
     */
    public function destroy(JornadaLaboral $jornada)
    {
        $jornada->delete();

        return redirect()
            ->route('jornadas.index')
            ->with('success', 'Jornada laboral eliminada correctamente.');
    }

    private function validarDatosJornada(Request $request): array
    {
        return $request->validate([
            'manicurista_id' => ['required', 'exists:manicuristas,id'],
            'dia_semana' => ['required', 'integer', 'between:1,7'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
        ]);
    }

    private function hayCruceHorario(
        int $manicuristaId,
        int $diaSemana,
        string $horaInicio,
        string $horaFin,
        ?int $excluirId = null
    ): bool {
        return JornadaLaboral::where('manicurista_id', $manicuristaId)
            ->where('dia_semana', $diaSemana)
            ->when($excluirId, fn ($query) => $query->where('id', '!=', $excluirId))
            ->where('hora_inicio', '<', $horaFin)
            ->where('hora_fin', '>', $horaInicio)
            ->exists();
    }
}
