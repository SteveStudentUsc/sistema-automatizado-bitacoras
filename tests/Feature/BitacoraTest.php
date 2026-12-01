<?php

namespace Tests\Feature;

use App\Models\Equipo;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BitacoraTest extends TestCase
{
    use RefreshDatabase;

    private function operario(): User
    {
        $rol = Role::create(['nombre' => Role::OPERARIO]);

        return User::create([
            'name' => 'Operario',
            'email' => 'operario@bitacoras.test',
            'password' => 'password',
            'role_id' => $rol->id,
            'activo' => true,
        ]);
    }

    private function datos(Equipo $equipo): array
    {
        return [
            'equipo_id' => $equipo->id,
            'fecha' => now()->toDateString(),
            'turno' => 'mañana',
            'tipo' => 'operacion',
            'titulo' => 'Registro de prueba',
            'descripcion' => 'Descripción de la novedad registrada.',
            'estado' => 'abierta',
        ];
    }

    public function test_requiere_autenticacion_para_registrar(): void
    {
        $this->get(route('bitacoras.create'))->assertRedirect('/login');
    }

    public function test_valida_campos_obligatorios(): void
    {
        $this->actingAs($this->operario())
            ->post(route('bitacoras.store'), [])
            ->assertSessionHasErrors(['equipo_id', 'fecha', 'turno', 'tipo', 'titulo', 'descripcion', 'estado']);
    }

    public function test_registra_bitacora_y_auditoria(): void
    {
        $usuario = $this->operario();
        $equipo = Equipo::create(['codigo' => 'EQ-01', 'nombre' => 'Fermentador']);

        $respuesta = $this->actingAs($usuario)
            ->post(route('bitacoras.store'), $this->datos($equipo));

        $respuesta->assertRedirect();

        $this->assertDatabaseHas('bitacoras', [
            'titulo' => 'Registro de prueba',
            'user_id' => $usuario->id,
            'equipo_id' => $equipo->id,
        ]);
        $this->assertDatabaseHas('auditorias', ['accion' => 'crear', 'user_id' => $usuario->id]);
    }

    public function test_busqueda_por_historico_filtra_registros(): void
    {
        $usuario = $this->operario();
        $equipo = Equipo::create(['codigo' => 'EQ-01', 'nombre' => 'Fermentador']);
        $this->actingAs($usuario)->post(route('bitacoras.store'), $this->datos($equipo));

        $this->actingAs($usuario)
            ->get(route('bitacoras.index', ['busqueda' => 'Registro de prueba']))
            ->assertSee('Registro de prueba');

        $this->actingAs($usuario)
            ->get(route('bitacoras.index', ['busqueda' => 'no existe']))
            ->assertDontSee('Registro de prueba');
    }
}
