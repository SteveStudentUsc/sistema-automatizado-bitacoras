<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pantalla_de_login_es_visible(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
    }

    public function test_usuario_puede_iniciar_sesion(): void
    {
        $rol = Role::create(['nombre' => Role::OPERARIO]);
        $usuario = User::create([
            'name' => 'Operario Prueba',
            'email' => 'prueba@bitacoras.test',
            'password' => 'password',
            'role_id' => $rol->id,
            'activo' => true,
        ]);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_credenciales_incorrectas_no_autentican(): void
    {
        $this->post('/login', ['email' => 'no@existe.test', 'password' => 'malo'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_usuario_inactivo_no_puede_ingresar(): void
    {
        $rol = Role::create(['nombre' => Role::OPERARIO]);
        $usuario = User::create([
            'name' => 'Inactivo',
            'email' => 'inactivo@bitacoras.test',
            'password' => 'password',
            'role_id' => $rol->id,
            'activo' => false,
        ]);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
