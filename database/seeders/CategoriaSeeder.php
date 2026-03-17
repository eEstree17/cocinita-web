<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use Illuminate\Support\Str;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Desayunos',
                'descripcion' => 'Empieza tu día con energía',
                'icono' => '🍳',
                'orden' => 1
            ],
            [
                'nombre' => 'Tacos',
                'descripcion' => 'Los mejores tacos de la ciudad',
                'icono' => '🌮',
                'orden' => 2
            ],
            [
                'nombre' => 'Enchiladas',
                'descripcion' => 'Tradición mexicana',
                'icono' => '🌯',
                'orden' => 3
            ],
            [
                'nombre' => 'Sopas',
                'descripcion' => 'Calientitas y reconfortantes',
                'icono' => '🍲',
                'orden' => 4
            ],
            [
                'nombre' => 'Bebidas',
                'descripcion' => 'Refrescantes y naturales',
                'icono' => '🥤',
                'orden' => 5
            ],
            [
                'nombre' => 'Postres',
                'descripcion' => 'Dulces tentaciones',
                'icono' => '🍰',
                'orden' => 6
            ],
        ];

        foreach ($categorias as $cat) {
            Categoria::updateOrCreate(
                ['nombre' => $cat['nombre']],
                [
                    'slug' => Str::slug($cat['nombre']),
                    'descripcion' => $cat['descripcion'],
                    'icono' => $cat['icono'],
                    'orden' => $cat['orden'],
                    'activo' => true,
                ]
            );
        }

        $this->command->info('✅ Categorías creadas exitosamente');
    }
}