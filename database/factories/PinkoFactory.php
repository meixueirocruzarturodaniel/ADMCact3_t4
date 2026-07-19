<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PinkoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'nivel_de_agresividad' => fake()->randomElement(['Bajo', 'Medio', 'Alto', 'Peligro Extremo']),
            'dueno_id' => \App\Models\Dueno::factory(),
        ];
    }
}