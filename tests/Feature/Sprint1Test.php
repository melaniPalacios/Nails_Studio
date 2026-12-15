<?php

namespace Tests\Feature;

use App\Models\JornadaLaboral;
use App\Models\Manicurista;
use App\Models\Servicio;
use App\Models\User;
use Database\Seeders\ServicioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Sprint1Test extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_carga_catalogo_estandar_sin_duplicar(): void
    {
        $this->seed(ServicioSeeder::class);
        $cantidadInicial = Servicio::count();

        $this->seed(ServicioSeeder::class);

        $this->assertGreaterThanOrEqual(6, $cantidadInicial);
        $this->assertSame($cantidadInicial, Servicio::count());
        $this->assertDatabaseHas('servicios', [
            'nombre' => 'Manicure Semipermanente',
            'precio' => 45000,
            'duracion_minutos' => 60,
            'activo' => true,
        ]);
    }

    public function test_catalogo_publico_muestra_activos_oculta_inactivos_y_sin_enlaces_privados(): void
    {
        Servicio::create([
            'nombre' => 'Manicure Semipermanente',
            'descripcion' => 'Esmaltado duradero',
            'precio' => 45000,
            'duracion_minutos' => 60,
            'activo' => true,
        ]);

        Servicio::create([
            'nombre' => 'Servicio Retirado',
            'descripcion' => 'No visible al público',
            'precio' => 30000,
            'duracion_minutos' => 45,
            'activo' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Manicure Semipermanente')
            ->assertSee('$45.000')
            ->assertSee('60 minutos')
            ->assertDontSee('Servicio Retirado')
            ->assertDontSee('/equipoNails')
            ->assertDontSee('/jornadas');
    }

    public function test_catalogo_publico_muestra_mensaje_cuando_no_hay_servicios(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Actualmente no hay servicios disponibles.');
    }

    public function test_panel_privado_registra_manicurista_valida_datos_y_cambia_estado(): void
    {
        $this->actingAs(User::factory()->create(['email' => config('auth.admin_email')]));

        $invalida = $this->post('/equipoNails', [
            'nombre' => '   ',
            'celular' => '-------',
            'correo' => 'no-es-correo',
        ]);

        $invalida->assertSessionHasErrors(['nombre', 'celular', 'correo']);
        $this->assertDatabaseCount('manicuristas', 0);

        $valida = $this->post('/equipoNails', [
            'nombre' => 'Laura Méndez',
            'celular' => '3105556677',
            'correo' => 'laura@nailsstudio.test',
        ]);

        $valida->assertRedirect(route('manicuristas.index'));

        $manicurista = Manicurista::where('correo', 'laura@nailsstudio.test')->firstOrFail();
        $this->assertTrue($manicurista->activa);

        $this->get('/equipoNails')
            ->assertOk()
            ->assertSee('Laura Méndez')
            ->assertSee('Activa');

        $this->patch(route('manicuristas.toggleEstado', $manicurista))
            ->assertRedirect(route('manicuristas.index'));

        $this->assertFalse($manicurista->fresh()->activa);

        $this->patch(route('manicuristas.toggleEstado', $manicurista))
            ->assertRedirect(route('manicuristas.index'));

        $this->assertTrue($manicurista->fresh()->activa);
    }

    public function test_jornadas_permite_crear_editar_filtrar_y_eliminar_sin_cruces(): void
    {
        $this->actingAs(User::factory()->create(['email' => config('auth.admin_email')]));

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

        // Rango inválido
        $this->post('/jornadas', [
            'manicurista_id' => $camila->id,
            'dia_semana' => 1,
            'hora_inicio' => '14:00',
            'hora_fin' => '12:00',
        ])->assertSessionHasErrors(['hora_fin']);

        // Jornada válida
        $this->post('/jornadas', [
            'manicurista_id' => $camila->id,
            'dia_semana' => 1,
            'hora_inicio' => '09:00',
            'hora_fin' => '13:00',
        ])->assertRedirect(route('jornadas.index'));

        $jornadaCamila = JornadaLaboral::firstOrFail();

        // Cruce para la misma manicurista y día
        $this->post('/jornadas', [
            'manicurista_id' => $camila->id,
            'dia_semana' => 1,
            'hora_inicio' => '12:00',
            'hora_fin' => '15:00',
        ])->assertSessionHasErrors(['hora_inicio']);

        // Mismo horario para otra manicurista sí es válido
        $this->post('/jornadas', [
            'manicurista_id' => $valeria->id,
            'dia_semana' => 1,
            'hora_inicio' => '09:00',
            'hora_fin' => '13:00',
        ])->assertRedirect(route('jornadas.index'));

        // Filtrado por manicurista (Valeria sigue en el selector, pero no en tarjetas de jornada)
        $this->get(route('jornadas.index', ['manicurista_id' => $camila->id]))
            ->assertOk()
            ->assertSee('Editar jornada de Camila Torres')
            ->assertDontSee('Editar jornada de Valeria Díaz');

        // Edición sin chocar consigo misma
        $this->put(route('jornadas.update', $jornadaCamila), [
            'manicurista_id' => $camila->id,
            'dia_semana' => 1,
            'hora_inicio' => '09:00',
            'hora_fin' => '14:00',
        ])->assertRedirect(route('jornadas.index'));

        $this->assertDatabaseHas('jornadas_laborales', [
            'id' => $jornadaCamila->id,
            'hora_fin' => '14:00',
        ]);

        // Eliminación
        $this->delete(route('jornadas.destroy', $jornadaCamila))
            ->assertRedirect(route('jornadas.index'));

        $this->assertDatabaseMissing('jornadas_laborales', [
            'id' => $jornadaCamila->id,
        ]);
    }
}
