<?php

namespace Database\Seeders;

use App\Models\Equipo;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        $equipos = [
            ['codigo' => 'EQ-001', 'nombre' => 'Fermentador 1', 'area' => 'Fermentación', 'descripcion' => 'Fermentador industrial de 500 L.'],
            ['codigo' => 'EQ-002', 'nombre' => 'Centrífuga', 'area' => 'Separación', 'descripcion' => 'Centrífuga de disco automática.'],
            ['codigo' => 'EQ-003', 'nombre' => 'Tanque de almacenamiento', 'area' => 'Almacenamiento', 'descripcion' => 'Tanque inoxidable de 1000 L.'],
            ['codigo' => 'EQ-004', 'nombre' => 'Compresor de aire', 'area' => 'Servicios generales', 'descripcion' => 'Compresor de tornillo de 10 bar.'],
        ];

        foreach ($equipos as $equipo) {
            Equipo::firstOrCreate(['codigo' => $equipo['codigo']], $equipo);
        }
    }
}
