<?php

namespace Database\Seeders;

use App\Models\Auditoria;
use App\Models\Bitacora;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Database\Seeder;

class BitacoraSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'operario@bitacoras.test')->firstOrFail();
        $equipos = Equipo::all();

        $datos = [
            ['Fermentación estable', 'Se verificó temperatura y pH dentro de los rangos definidos.', 'operacion', 'cerrada', 'mañana'],
            ['Novedad en agitador', 'Se registró ruido intermitente en el agitador principal.', 'novedad', 'en_proceso', 'tarde'],
            ['Mantenimiento preventivo', 'Se realizó limpieza y revisión de sellos mecánicos.', 'mantenimiento', 'cerrada', 'mañana'],
            ['Desvío de presión', 'La presión superó el límite durante 5 minutos; se ajustó la válvula.', 'incidente', 'abierta', 'noche'],
        ];

        foreach ($datos as $i => $item) {
            $equipo = $equipos[$i % $equipos->count()];
            $fecha = now()->subDays(count($datos) - $i)->toDateString();

            $bitacora = Bitacora::firstOrCreate(
                [
                    'equipo_id' => $equipo->id,
                    'fecha' => $fecha,
                    'turno' => $item[4],
                    'titulo' => $item[0],
                ],
                [
                    'user_id' => $user->id,
                    'descripcion' => $item[1],
                    'tipo' => $item[2],
                    'estado' => $item[3],
                ]
            );

            Auditoria::firstOrCreate([
                'bitacora_id' => $bitacora->id,
                'user_id' => $user->id,
                'accion' => 'crear',
            ], [
                'detalles' => 'Registro inicial desde semilla de datos.',
                'ip' => '127.0.0.1',
            ]);
        }
    }
}
