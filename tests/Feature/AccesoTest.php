<?php

namespace Tests\Feature;

use App\Models\Permiso;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccesoTest extends TestCase
{
    use RefreshDatabase;

    public function test_inicia_y_cierra_sesion(): void
    {
        $usuario = User::factory()->create();

        $this->post(route('login.store'), ['email' => $usuario->email, 'password' => 'password'])->assertRedirect(route('inicio'));
        $this->assertAuthenticatedAs($usuario);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_rechaza_una_contrasena_incorrecta_y_bloquea_al_sexto_intento(): void
    {
        $usuario = User::factory()->create();

        for ($intento = 1; $intento <= 5; $intento++) {
            $this->post(route('login.store'), ['email' => $usuario->email, 'password' => 'incorrecta'])
                ->assertSessionHasErrors(['email' => __('auth.failed')]);
        }

        $this->post(route('login.store'), ['email' => $usuario->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_una_cuenta_inactiva_no_entra_y_pierde_la_sesion_abierta(): void
    {
        $usuario = User::factory()->create(['activo' => false]);

        $this->post(route('login.store'), ['email' => $usuario->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($usuario->refresh())->get(route('inicio'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_un_usuario_solo_puede_lo_que_le_autorizan(): void
    {
        $usuario = User::factory()->create();
        $usuario->permisos()->attach(Permiso::create(['clave' => 'ventas', 'descripcion' => 'Registrar ventas']));

        $this->assertTrue(Gate::forUser($usuario)->allows('ventas'));
        $this->assertFalse(Gate::forUser($usuario)->allows('compras'));

        $this->actingAs($usuario)->get(route('usuarios.index'))->assertForbidden();
        $this->actingAs($usuario)->post(route('usuarios.store'), [])->assertForbidden();
        $this->actingAs($usuario)->get(route('inicio'))->assertSee('Ventas')->assertDontSee('Compras');
    }

    public function test_el_administrador_crea_un_usuario_con_permisos(): void
    {
        $permiso = Permiso::create(['clave' => 'ventas', 'descripcion' => 'Registrar ventas']);
        $rol = Rol::create(['nombre' => 'Usuario']);

        $this->actingAs(User::factory()->administrador()->create())->post(route('usuarios.store'), [
            'name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'clave-de-prueba', 'password_confirmation' => 'clave-de-prueba',
            'rol_id' => $rol->id, 'activo' => '1', 'permisos' => [$permiso->id],
        ])->assertRedirect(route('usuarios.index'))->assertSessionHasNoErrors();

        $ana = User::firstWhere('email', 'ana@example.com');
        $this->assertTrue($ana->activo);
        $this->assertTrue($ana->tienePermiso('ventas'));
        $this->assertTrue(Hash::check('clave-de-prueba', $ana->password));
    }

    public function test_editar_sin_contrasena_conserva_la_anterior(): void
    {
        $ana = User::factory()->administrador()->create();
        $anterior = $ana->password;

        $this->actingAs(User::factory()->administrador()->create())->put(route('usuarios.update', $ana), [
            'name' => 'Ana Nueva', 'email' => $ana->email, 'password' => '', 'password_confirmation' => '', 'rol_id' => $ana->rol_id, 'activo' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Ana Nueva', $ana->refresh()->name);
        $this->assertSame($anterior, $ana->password);
    }

    public function test_el_administrador_no_puede_quitarse_el_acceso(): void
    {
        $admin = User::factory()->administrador()->create();

        $this->actingAs($admin)->put(route('usuarios.update', $admin), [
            'name' => $admin->name, 'email' => $admin->email, 'rol_id' => $admin->rol_id,
        ])->assertSessionHasErrors('rol_id');

        $this->assertTrue($admin->refresh()->activo);
    }

    public function test_el_comando_crea_el_administrador_y_exige_confirmar_la_contrasena(): void
    {
        $primera = 'Escribe la contraseña (mínimo 8 caracteres, no se verá al escribir)';

        $this->artisan('admin:crear', ['email' => 'admin@example.com'])
            ->expectsQuestion($primera, 'clave-de-prueba')->expectsQuestion('Escríbela otra vez', 'otra-distinta')->assertFailed();
        $this->assertDatabaseEmpty('users');

        $this->artisan('admin:crear', ['email' => 'admin@example.com'])
            ->expectsQuestion($primera, 'clave-de-prueba')->expectsQuestion('Escríbela otra vez', 'clave-de-prueba')->assertSuccessful();
        $this->assertTrue(User::firstWhere('email', 'admin@example.com')->esAdministrador());
    }
}
