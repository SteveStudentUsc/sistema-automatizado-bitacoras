<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function usuarioConRol(string $rol): User
    {
        $modelo = Role::create(['nombre' => $rol]);

        return User::create([
            'name' => 'Usuario '.$rol,
            'email' => $rol.'@bitacoras.test',
            'password' => 'password',
            'role_id' => $modelo->id,
            'activo' => true,
        ]);
    }

    public function test_operario_no_puede_administrar_usuarios(): void
    {
        $this->actingAs($this->usuarioConRol(Role::OPERARIO))
            ->get(route('usuarios.index'))
            ->assertForbidden();
    }

    public function test_supervisor_no_puede_administrar_equipos(): void
    {
        $this->actingAs($this->usuarioConRol(Role::SUPERVISOR))
            ->get(route('equipos.index'))
            ->assertForbidden();
    }

    public function test_administrador_puede_administrar_usuarios_y_equipos(): void
    {
        $admin = $this->usuarioConRol(Role::ADMINISTRADOR);

        $this->actingAs($admin)->get(route('usuarios.index'))->assertOk();
        $this->actingAs($admin)->get(route('equipos.index'))->assertOk();
    }

    public function test_operario_puede_registrar_bitacoras(): void
    {
        $this->actingAs($this->usuarioConRol(Role::OPERARIO))
            ->get(route('bitacoras.create'))
            ->assertOk();
    }
}
