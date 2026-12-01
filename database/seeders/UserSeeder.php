<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('nombre', 'administrador')->firstOrFail();
        $supervisor = Role::where('nombre', 'supervisor')->firstOrFail();
        $operario = Role::where('nombre', 'operario')->firstOrFail();

        $users = [
            ['name' => 'Admin Sistema', 'email' => 'admin@bitacoras.test', 'role_id' => $admin->id],
            ['name' => 'Supervisor Planta', 'email' => 'supervisor@bitacoras.test', 'role_id' => $supervisor->id],
            ['name' => 'Operario Turno Mañana', 'email' => 'operario@bitacoras.test', 'role_id' => $operario->id],
        ];

        foreach ($users as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                $data + ['password' => bcrypt('password')]
            );
        }
    }
}
