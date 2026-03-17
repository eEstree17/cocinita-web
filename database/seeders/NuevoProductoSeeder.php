<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Categoria;

class NuevoProductoSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Iniciando ProductoSeeder...');
        
        // Obtener categorías
        $categorias = Categoria::all()->keyBy('nombre');
        
        if ($categorias->isEmpty()) {
            $this->command->error('❌ No hay categorías. Ejecuta primero: php artisan db:seed --class=CategoriaSeeder');
            return;
        }

        $this->command->info('✅ Categorías encontradas: ' . $categorias->count());

        $productos = [
            [
                'nombre' => 'Chilaquiles Verdes',
                'descripcion' => 'Totopos crujientes con salsa verde, crema, queso fresco y cebolla',
                'precio' => 89.00,
                'categoria' => 'Desayunos',
                'imagen' => 'https://patijinich.com/es/wp-content/uploads/sites/3/2017/07/207-chilaquiles-verdes.jpg',
                'stock' => 50,
                'destacado' => true,
            ],
            [
                'nombre' => 'Tacos al Pastor',
                'descripcion' => 'Tortilla de maíz con pastor, piña, cebolla y cilantro',
                'precio' => 120.00,
                'categoria' => 'Tacos',
                'imagen' => 'https://images.unsplash.com/photo-1599974579688-8dbdd335c77f',
                'stock' => 45,
                'destacado' => true,
            ],
            [
                'nombre' => 'Enchiladas de Mole',
                'descripcion' => 'Tortillas bañadas en mole poblano con pollo deshebrado',
                'precio' => 135.00,
                'categoria' => 'Enchiladas',
                'imagen' => 'https://comedera.com/wp-content/uploads/sites/9/2025/10/enmoladas-de-pollo.jpg',
                'stock' => 30,
                'destacado' => false,
            ],
            [
                'nombre' => 'Huevos Rancheros',
                'descripcion' => 'Huevos estrellados sobre tortilla con salsa ranchera',
                'precio' => 95.00,
                'categoria' => 'Desayunos',
                'imagen' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8',
                'stock' => 25,
                'destacado' => false,
            ],
            [
                'nombre' => 'Pozole Rojo',
                'descripcion' => 'Caldo tradicional con maíz cacahuazintle y carne de cerdo',
                'precio' => 145.00,
                'categoria' => 'Sopas',
                'imagen' => 'https://www.cocinavital.mx/wp-content/uploads/2024/05/pozole-rojo-1-634x420.jpg',
                'stock' => 20,
                'destacado' => false,
            ],
            [
                'nombre' => 'Flan Napolitano',
                'descripcion' => 'Postre tradicional de huevo con caramelo',
                'precio' => 65.00,
                'categoria' => 'Postres',
                'imagen' => 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjqjMREXFNkfAtrZ2-MCFc1iQAOXIC-d7QjMPvXLeLlMeEDuMuXLqmnbXp_-pIAHIusNl7J2ognvuKKlG-XvAkXKsKTr0AjtDYy4EARgXJH9d9h88dYGZv26NeU4RlsQaf_RSHIt-gFEQk//?imgmax=800',
                'stock' => 15,
                'destacado' => false,
            ],
            [
                'nombre' => 'Agua de Horchata',
                'descripcion' => 'Refrescante bebida de arroz con canela',
                'precio' => 35.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://i.blogs.es/264ec5/como-hacer-agua-de-horchata-arroz-2-/650_1200.jpg',
                'stock' => 100,
                'destacado' => false,
            ],
            [
                'nombre' => 'Jamaica',
                'descripcion' => 'Agua fresca de flor de jamaica',
                'precio' => 35.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1546173159-315724a31696',
                'stock' => 100,
                'destacado' => false,
            ],
        ];

        $contador = 0;
        foreach ($productos as $item) {
            // Buscar categoría por nombre
            $categoria = null;
            foreach ($categorias as $cat) {
                if ($cat->nombre === $item['categoria']) {
                    $categoria = $cat;
                    break;
                }
            }
            
            $categoriaId = $categoria ? $categoria->id : 1;
            
            try {
                Producto::updateOrCreate(
                    ['nombre' => $item['nombre']],
                    [
                        'descripcion' => $item['descripcion'],
                        'precio' => $item['precio'],
                        'categoria_id' => $categoriaId,
                        'imagen_principal' => $item['imagen'],
                        'stock' => $item['stock'],
                        'stock_minimo' => 5,
                        'disponible' => true,
                        'destacado' => $item['destacado'],
                    ]
                );
                $contador++;
                $this->command->info("  ✅ Creado: {$item['nombre']}");
            } catch (\Exception $e) {
                $this->command->error("  ❌ Error con {$item['nombre']}: " . $e->getMessage());
            }
        }

        $this->command->info("=================================");
        $this->command->info("🎉 {$contador} productos creados exitosamente");
        $this->command->info("=================================");
    }
}