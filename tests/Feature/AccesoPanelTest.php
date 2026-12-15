<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesoPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_se_puede_encontrar_el_login_desde_el_catalogo_y_los_accesos_directos(): void
    {
        $this->get('/')->assertOk()->assertSee(route('login'))->assertSee('Acceso administrativo');
        $this->get('/admin')->assertRedirectToRoute('login');
        $this->get('/login')->assertRedirectToRoute('login');
        $this->get('/admin/login')->assertOk()->assertSee('name="password"', false);
    }

    public function test_una_cuenta_sin_permisos_no_puede_entrar_ni_usar_una_sesion_anterior(): void
    {
        $user = User::factory()->create(['password' => 'clave-de-prueba']);
        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'clave-de-prueba',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user);
        $this->get('/agenda')->assertForbidden();
        $this->get('/equipoNails')->assertForbidden();
        $this->get('/jornadas')->assertForbidden();
        $this->get('/admin/login')->assertOk()->assertSee('Ingresar al panel');
    }

    public function test_login_regresa_al_panel_solicitado_y_logout_cierra_el_acceso(): void
    {
        config(['auth.admin_email' => 'admin@example.test']);
        $user = User::factory()->create(['email' => 'admin@example.test', 'password' => 'clave-de-prueba']);

        $this->get('/equipoNails')->assertRedirectToRoute('login');
        $this->get('/admin/login')->assertOk()->assertSee('Ingresar al panel');
        $this->post('/admin/login', [
            'email' => ' ADMIN@example.test ',
            'password' => 'clave-de-prueba',
        ])->assertRedirectToRoute('manicuristas.index');
        $this->assertAuthenticatedAs($user);
        $this->get('/admin/login')->assertRedirectToRoute('agenda.index');
        $this->get('/equipoNails')->assertOk()->assertSee($user->name);
        $this->post('/admin/logout')->assertRedirectToRoute('login');
        $this->assertGuest();
        $this->get('/agenda')->assertRedirectToRoute('login');
    }

    public function test_una_clave_incorrecta_no_abre_el_panel(): void
    {
        $user = User::factory()->create(['email' => config('auth.admin_email')]);
        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'incorrecta',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
