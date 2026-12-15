<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\JornadaLaboral;
use App\Models\Manicurista;
use App\Models\Servicio;
use App\Models\User;
use App\Services\AgendaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaPrivadaYServiciosTest extends TestCase
{
    use RefreshDatabase;

    public function test_ruta_servicios_muestra_catalogo_estilizado_sin_enlaces_privados(): void
    {
        $activo = Servicio::create([
            'nombre' => 'Manicure Semipermanente',
            'descripcion' => 'Esmaltado profesional',
            'precio' => 45000,
            'duracion_minutos' => 60,
            'activo' => true,
        ]);

        Servicio::create([
            'nombre' => 'Servicio Inactivo',
            'descripcion' => 'Oculto',
            'precio' => 20000,
            'duracion_minutos' => 30,
            'activo' => false,
        ]);

        $response = $this->get('/servicios');

        $response->assertOk()
            ->assertSee('Manicure Semipermanente')
            ->assertSee('Reservar este servicio')
            ->assertSee(route('citas.create', ['servicio_id' => $activo->id]), false)
            ->assertDontSee('Servicio Inactivo')
            ->assertDontSee('/equipoNails')
            ->assertDontSee('/jornadas')
            ->assertDontSee('/agenda');

        $this->get('/')
            ->assertOk()
            ->assertSee(route('servicios.index').'#servicios', false)
            ->assertDontSee('/agenda');
    }

    public function test_agenda_privada_filtra_por_manicurista_y_fecha_y_muestra_estado_vacio(): void
    {
        $this->actingAs(User::factory()->create(['email' => config('auth.admin_email')]));

        $servicio = Servicio::create([
            'nombre' => 'Pedicure Spa',
            'descripcion' => 'Cuidado completo',
            'precio' => 50000,
            'duracion_minutos' => 60,
            'activo' => true,
        ]);

        $camila = Manicurista::create([
            'nombre' => 'Camila Torres',
            'celular' => '3001112233',
            'correo' => 'camila@nailsstudio.test',
            'activa' => true,
        ]);

        $valeria = Manicurista::create([
            'nombre' => 'Valeria Díaz',
            'celular' => '3004445566',
            'correo' => 'valeria@nailsstudio.test',
            'activa' => true,
        ]);

        $fecha1 = now()->addDays(2)->toDateString();
        $fecha2 = now()->addDays(3)->toDateString();

        Cita::create([
            'codigo_reserva' => 'NS-AAA111',
            'servicio_id' => $servicio->id,
            'manicurista_id' => $camila->id,
            'fecha' => $fecha1,
            'hora_inicio' => '09:00:00',
            'hora_fin' => '10:00:00',
            'precio' => 50000,
            'duracion_minutos' => 60,
            'cliente_nombre' => 'Sofía Medina',
            'cliente_celular' => '3101234567',
            'cliente_correo' => 'sofia@ejemplo.com',
            'estado' => 'activa',
        ]);

        Cita::create([
            'codigo_reserva' => 'NS-BBB222',
            'servicio_id' => $servicio->id,
            'manicurista_id' => $valeria->id,
            'fecha' => $fecha2,
            'hora_inicio' => '10:00:00',
            'hora_fin' => '11:00:00',
            'precio' => 50000,
            'duracion_minutos' => 60,
            'cliente_nombre' => 'Paula Castro',
            'cliente_celular' => '3117654321',
            'cliente_correo' => 'paula@ejemplo.com',
            'estado' => 'activa',
        ]);

        // Vista general agrupada por manicurista
        $this->get(route('agenda.index'))
            ->assertOk()
            ->assertSee('Camila Torres')
            ->assertSee('Valeria Díaz')
            ->assertSee('Sofía Medina')
            ->assertSee('3101234567')
            ->assertSee('sofia@ejemplo.com')
            ->assertSee('Paula Castro');

        // Filtro por manicurista y fecha específica
        $this->get(route('agenda.index', ['manicurista_id' => $camila->id, 'fecha' => $fecha1]))
            ->assertOk()
            ->assertSee('NS-AAA111')
            ->assertSee('Sofía Medina')
            ->assertDontSee('NS-BBB222')
            ->assertDontSee('Paula Castro');

        // Agenda vacía para fecha sin citas
        $this->get(route('agenda.index', ['manicurista_id' => $camila->id, 'fecha' => $fecha2]))
            ->assertOk()
            ->assertSee('No hay citas registradas para los filtros seleccionados.');
    }

    public function test_cancelar_cita_desde_agenda_privada_libera_disponibilidad_sin_afectar_otra_manicurista(): void
    {
        $this->actingAs(User::factory()->create(['email' => config('auth.admin_email')]));

        $servicio = Servicio::create([
            'nombre' => 'Manicure Tradicional',
            'descripcion' => 'Clásico',
            'precio' => 25000,
            'duracion_minutos' => 30,
            'activo' => true,
        ]);

        $camila = Manicurista::create([
            'nombre' => 'Camila Torres',
            'celular' => '3001112233',
            'correo' => 'camila@nailsstudio.test',
            'activa' => true,
        ]);

        $valeria = Manicurista::create([
            'nombre' => 'Valeria Díaz',
            'celular' => '3004445566',
            'correo' => 'valeria@nailsstudio.test',
            'activa' => true,
        ]);

        $manana = now()->addDay();

        foreach ([$camila, $valeria] as $prof) {
            JornadaLaboral::create([
                'manicurista_id' => $prof->id,
                'dia_semana' => $manana->dayOfWeekIso,
                'hora_inicio' => '09:00:00',
                'hora_fin' => '11:00:00',
            ]);
        }

        $agendaService = app(AgendaService::class);

        $citaCamila = $agendaService->reservarCita([
            'servicio_id' => $servicio->id,
            'manicurista_id' => $camila->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:00',
            'cliente_nombre' => 'Laura Gómez',
            'cliente_celular' => '3115554433',
            'cliente_correo' => 'laura@ejemplo.com',
        ]);

        $citaValeria = $agendaService->reservarCita([
            'servicio_id' => $servicio->id,
            'manicurista_id' => $valeria->id,
            'fecha' => $manana->toDateString(),
            'hora_inicio' => '09:00',
            'cliente_nombre' => 'Andrea Ruiz',
            'cliente_celular' => '3128889900',
            'cliente_correo' => 'andrea@ejemplo.com',
        ]);

        $this->patch(route('agenda.cancelar', $citaCamila))
            ->assertRedirect(route('agenda.index'));

        $this->assertSame('cancelada', $citaCamila->fresh()->estado);
        $this->assertSame('activa', $citaValeria->fresh()->estado);

        $bloquesCamila = $agendaService->obtenerBloquesDisponibles(
            $camila->id,
            $servicio->id,
            $manana->toDateString()
        );

        $this->assertContains('09:00', array_column($bloquesCamila, 'hora_inicio'));
    }
}
