<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['id' => 1, 'nombre' => 'admin', 'descripcion' => 'Administrador del sistema'],
            ['id' => 2, 'nombre' => 'empleado', 'descripcion' => 'Empleado / Mesero'],
            ['id' => 3, 'nombre' => 'cliente', 'descripcion' => 'Cliente del restaurante'],
        ];

        foreach ($roles as $rol) {
            Rol::updateOrCreate(
                ['id' => $rol['id']],
                $rol
            );
        }
    }
}