<?php

namespace Tests\Feature;

use App\Models\Bitacora;
use App\Models\Equipo;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReporteTest extends TestCase
{
    use RefreshDatabase;

    private function supervisor(): User
    {
        $rol = Role::create(['nombre' => Role::SUPERVISOR]);

        return User::create([
            'name' => 'Supervisor',
            'email' => 'supervisor@bitacoras.test',
            'password' => 'password',
            'role_id' => $rol->id,
            'activo' => true,
        ]);
    }

    private function crearBitacora(User $usuario, Equipo $equipo): Bitacora
    {
        return Bitacora::create([
            'equipo_id' => $equipo->id,
            'user_id' => $usuario->id,
            'fecha' => now()->toDateString(),
            'turno' => 'tarde',
            'tipo' => 'novedad',
            'titulo' => 'Novedad en agitador',
            'descripcion' => 'Ruido intermitente.',
            'estado' => 'abierta',
        ]);
    }

    public function test_reporte_muestra_registros_y_totales(): void
    {
        $usuario = $this->supervisor();
        $equipo = Equipo::create(['codigo' => 'EQ-01', 'nombre' => 'Fermentador']);
        $this->crearBitacora($usuario, $equipo);

        $this->actingAs($usuario)
            ->get(route('reportes.index'))
            ->assertOk()
            ->assertSee('Novedad en agitador')
            ->assertSee('Total de registros');
    }

    public function test_exporta_csv_con_cabeceras_y_datos(): void
    {
        $usuario = $this->supervisor();
        $equipo = Equipo::create(['codigo' => 'EQ-01', 'nombre' => 'Fermentador']);
        $this->crearBitacora($usuario, $equipo);

        $respuesta = $this->actingAs($usuario)->get(route('reportes.exportar'));

        $respuesta->assertOk();
        $respuesta->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $contenido = $respuesta->getContent();
        $this->assertStringContainsString('Equipo', $contenido);
        $this->assertStringContainsString('Novedad en agitador', $contenido);
    }

    public function test_filtro_por_equipo_excluye_otros_registros(): void
    {
        $usuario = $this->supervisor();
        $equipoA = Equipo::create(['codigo' => 'EQ-01', 'nombre' => 'Fermentador']);
        $equipoB = Equipo::create(['codigo' => 'EQ-02', 'nombre' => 'Centrífuga']);
        $this->crearBitacora($usuario, $equipoA);

        $this->actingAs($usuario)
            ->get(route('reportes.index', ['equipo_id' => $equipoB->id]))
            ->assertDontSee('Novedad en agitador');
    }
}
