<?php

namespace Tests\Feature;

use App\Models\JornadaLaboral;
use App\Models\Manicurista;
use App\Models\Servicio;
use App\Services\AgendaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AgendaConcurrenciaTest extends TestCase
{
    use RefreshDatabase;

    private AgendaService $agenda;
    private Servicio $servicio;
    private Manicurista $manicurista;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agenda = app(AgendaService::class);

        $this->servicio = Servicio::create([
            'nombre' => 'Semipermanente',
            'descripcion' => 'Esmaltado semipermanente',
            'precio' => 45000,
            'duracion_minutos' => 60,
            'activo' => true,
        ]);

        $this->manicurista = Manicurista::create([
            'nombre' => 'Camila Torres',
            'celular' => '3001112233',
            'correo' => 'camila@nailsstudio.test',
            'activa' => true,
        ]);
    }

    public function test_reserva_desde_catalogo_hasta_comprobante_y_actualizacion_de_horarios(): void
    {
        $this->withoutVite();
        $fecha = now()->next(Carbon::WEDNESDAY)->toDateString();
        JornadaLaboral::create([
            'manicurista_id' => $this->manicurista->id,
            'dia_semana' => 3,
            'hora_inicio' => '09:00:00',
            'hora_fin' => '10:00:00',
        ]);

        $this->get(route('citas.create', ['servicio_id' => $this->servicio->id]))
            ->assertOk()
            ->assertSee('css/paleta.css')
            ->assertSee('Miércoles')
            ->assertSee('checked', false)
            ->assertSee('Confirmar reserva');

        $consulta = [
            'servicio_id' => $this->servicio->id,
            'manicurista_id' => $this->manicurista->id,
            'fecha' => $fecha,
        ];
        $url = route('citas.disponibilidad', $consulta);
        $this->getJson($url)->assertOk()->assertJsonPath('bloques.0.hora_inicio', '09:00');

        $this->followingRedirects()->post(route('citas.store'), $consulta + [
            'hora_inicio' => '09:00',
            'cliente_nombre' => 'Laura Pérez',
            'cliente_celular' => '3001234567',
            'cliente_correo' => 'laura@example.test',
        ])->assertOk()->assertSee('Comprobante de Cita')->assertSee('Camila Torres');

        $this->getJson($url)->assertOk()->assertJsonCount(0, 'bloques');
    }

    public function test_excluye_bloques_que_exceden_el_cierre_de_jornada(): void
    {
        $manana = now()->addDay();

        JornadaLaboral::create([
            'manicurista_id' => $this->manicurista->id,
            'dia_semana' => $manana->dayOfWeekIso,
            'hora_inicio' => '09:00:00',
            'hora_fin' => '11:00:00',
        ]);

        $bloques = $this->agenda->obtenerBloquesDisponibles(
            $this->manicurista->id,
            $this->servicio->id,
            $manana->toDateString()
        );

        $horas = array_column($bloques, 'hora_inicio');

        // Con 60 min de duración, caben 09:00 y 09:30 y 10:00, pero 10:30 excede las 11:00
        $this->assertEquals(['09:00', '09:30', '10:00'], $horas);
    }

    public function test_impide_cruce_de_citas_y_libera_al_cancelar(): void
    {
        $manana = now()->addDay();

        JornadaLaboral::create([
            'manicurista_id' => $this->manicurista->id,
            'dia_semana' => $manana->dayOfWeekIso,
            'hora_inicio' => '09:00:00',
            'hora_fin' => '12:00:00',
        ]);

        $cita = $this->agenda->reservarCita([
            'servicio_id' => $this->servicio->id,
            'manicurista_id' => $this->manicurista->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:00',
            'cliente_nombre' => 'Laura Gómez',
            'cliente_celular' => '3115554433',
            'cliente_correo' => 'laura@ejemplo.com',
        ]);

        // Intentar cruzar a las 09:30 debe fallar
        $this->expectException(RuntimeException::class);
        $this->agenda->reservarCita([
            'servicio_id' => $this->servicio->id,
            'manicurista_id' => $this->manicurista->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:30',
            'cliente_nombre' => 'Carlos Ruiz',
            'cliente_celular' => '3129998877',
            'cliente_correo' => 'carlos@ejemplo.com',
        ]);
    }

    public function test_dos_manicuristas_distintas_no_se_bloquean_entre_si(): void
    {
        $manana = now()->addDay();

        $otraManicurista = Manicurista::create([
            'nombre' => 'Valeria Díaz',
            'celular' => '3004445566',
            'correo' => 'valeria@nailsstudio.test',
            'activa' => true,
        ]);

        foreach ([$this->manicurista, $otraManicurista] as $prof) {
            JornadaLaboral::create([
                'manicurista_id' => $prof->id,
                'dia_semana' => $manana->dayOfWeekIso,
                'hora_inicio' => '09:00:00',
                'hora_fin' => '11:00:00',
            ]);
        }

        $this->agenda->reservarCita([
            'servicio_id' => $this->servicio->id,
            'manicurista_id' => $this->manicurista->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:00',
            'cliente_nombre' => 'Laura Gómez',
            'cliente_celular' => '3115554433',
            'cliente_correo' => 'laura@ejemplo.com',
        ]);

        $bloquesOtra = $this->agenda->obtenerBloquesDisponibles(
            $otraManicurista->id,
            $this->servicio->id,
            $manana->toDateString()
        );

        $this->assertContains('09:00', array_column($bloquesOtra, 'hora_inicio'));
    }

public function test_impide_cruce_de_citas(): void
    {
        $manana = now()->addDay();

        JornadaLaboral::create([
            'manicurista_id' => $this->manicurista->id,
            'dia_semana' => $manana->dayOfWeekIso,
            'hora_inicio' => '09:00:00',
            'hora_fin' => '12:00:00',
        ]);

        $this->agenda->reservarCita([
            'servicio_id' => $this->servicio->id,
            'manicurista_id' => $this->manicurista->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:00',
            'cliente_nombre' => 'Laura Gómez',
            'cliente_celular' => '3115554433',
            'cliente_correo' => 'laura@ejemplo.com',
        ]);

        $this->expectException(RuntimeException::class);
        $this->agenda->reservarCita([
            'servicio_id' => $this->servicio->id,
            'manicurista_id' => $this->manicurista->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:30',
            'cliente_nombre' => 'Carlos Ruiz',
            'cliente_celular' => '3129998877',
            'cliente_correo' => 'carlos@ejemplo.com',
        ]);
    }

    public function test_cancelar_cita_libera_el_bloque_horario(): void
    {
        $manana = now()->addDay();

        JornadaLaboral::create([
            'manicurista_id' => $this->manicurista->id,
            'dia_semana' => $manana->dayOfWeekIso,
            'hora_inicio' => '09:00:00',
            'hora_fin' => '11:00:00',
        ]);

        $cita = $this->agenda->reservarCita([
            'servicio_id' => $this->servicio->id,
            'manicurista_id' => $this->manicurista->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:00',
            'cliente_nombre' => 'Laura Gómez',
            'cliente_celular' => '3115554433',
            'cliente_correo' => 'laura@ejemplo.com',
        ]);

        $this->agenda->cancelarCita($cita->id);

        $bloques = $this->agenda->obtenerBloquesDisponibles(
            $this->manicurista->id,
            $this->servicio->id,
            $manana->toDateString()
        );

        $this->assertContains('09:00', array_column($bloques, 'hora_inicio'));
    }
}
