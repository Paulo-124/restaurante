<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'nombre' => fake()->randomElement([
                'Ceviche mixto',
                'Lomo saltado',
                'Ají de gallina',
                'Arroz con pollo',
                'Tallarín verde',
                'Chicharrón de pescado',
                'Chicha morada',
                'Limonada',
                'Pisco sour',
                'Suspiro limeño',
                'Picarones',
                'Rocoto relleno',
            ]),
            'descripcion' => fake()->optional()->sentence(),
            'precio' => fake()->randomFloat(2, 6, 60),
            'activo' => true,
        ];
    }

    public function agotado(): static
    {
        return $this->state(fn (array $attributes) => [
            'activo' => false,
        ]);
    }
}