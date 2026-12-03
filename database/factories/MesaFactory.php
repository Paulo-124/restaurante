<?php

namespace Database\Factories;

use App\Models\Mesa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mesa>
 */
class MesaFactory extends Factory
{
    protected $model = Mesa::class;

    public function definition(): array
    {
        return [
            'codigo' => 'M'.fake()->unique()->numerify('##'),
            'capacidad' => fake()->randomElement([2, 4, 4, 6, 8]),
            'estado' => 'libre',
            'activa' => true,
        ];
    }

    public function ocupada(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'ocupada',
        ]);
    }
}