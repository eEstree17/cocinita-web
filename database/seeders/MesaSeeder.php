<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mesa;

class MesaSeeder extends Seeder
{
    public function run(): void
    {
        $mesas = [
            ['codigo' => 'M-01', 'capacidad' => 2, 'ubicacion' => 'Interior'],
            ['codigo' => 'M-02', 'capacidad' => 4, 'ubicacion' => 'Interior'],
            ['codigo' => 'M-03', 'capacidad' => 4, 'ubicacion' => 'Terraza'],
            ['codigo' => 'M-04', 'capacidad' => 6, 'ubicacion' => 'Terraza'],
            ['codigo' => 'M-05', 'capacidad' => 8, 'ubicacion' => 'VIP'],
            ['codigo' => 'M-06', 'capacidad' => 2, 'ubicacion' => 'Barra'],
        ];

        foreach ($mesas as $mesa) {
            Mesa::create($mesa);
        }

        $this->command->info('✅ Mesas creadas exitosamente');
    }
}