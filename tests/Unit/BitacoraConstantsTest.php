<?php

namespace Tests\Unit;

use App\Http\Requests\BitacoraRequest;
use App\Models\Bitacora;
use App\Models\Role;
use PHPUnit\Framework\TestCase;

class BitacoraConstantsTest extends TestCase
{
    public function test_los_turnos_estan_definidos(): void
    {
        $this->assertSame(
            ['mañana' => 'Mañana', 'tarde' => 'Tarde', 'noche' => 'Noche'],
            Bitacora::TURNOS
        );
    }

    public function test_los_tipos_de_registro_estan_definidos(): void
    {
        $this->assertSame(
            ['operacion', 'novedad', 'mantenimiento', 'incidente'],
            array_keys(Bitacora::TIPOS)
        );
    }

    public function test_los_estados_estan_definidos(): void
    {
        $this->assertSame(
            ['abierta' => 'Abierta', 'en_proceso' => 'En proceso', 'cerrada' => 'Cerrada'],
            Bitacora::ESTADOS
        );
    }

    public function test_los_roles_del_sistema_estan_definidos(): void
    {
        $this->assertSame('administrador', Role::ADMINISTRADOR);
        $this->assertSame('supervisor', Role::SUPERVISOR);
        $this->assertSame('operario', Role::OPERARIO);
    }

    public function test_la_solicitud_valida_todos_los_campos_obligatorios(): void
    {
        $reglas = (new BitacoraRequest())->rules();

        foreach (['equipo_id', 'fecha', 'turno', 'tipo', 'titulo', 'descripcion', 'estado'] as $campo) {
            $this->assertArrayHasKey($campo, $reglas);
            $this->assertContains('required', $reglas[$campo]);
        }
    }
}
