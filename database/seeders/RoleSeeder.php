<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'administrador', 'descripcion' => 'Gestiona usuarios, equipos y bitácoras.'],
            ['nombre' => 'supervisor', 'descripcion' => 'Consulta el histórico, genera reportes y exporta información.'],
            ['nombre' => 'operario', 'descripcion' => 'Registra y consulta bitácoras de los equipos.'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['nombre' => $role['nombre']], $role);
        }
    }
}
