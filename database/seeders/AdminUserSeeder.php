<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrador',
                'email' => 'admin@cocinitatany.com',
                'password' => Hash::make('admin123'),
                'role' => 1,
            ],
            [
                'name' => 'Juan Pérez',
                'email' => 'juan@cocinitatany.com',
                'password' => Hash::make('empleado123'),
                'role' => 2,
            ],
            [
                'name' => 'María García',
                'email' => 'maria@test.com',
                'password' => Hash::make('cliente123'),
                'role' => 3,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}