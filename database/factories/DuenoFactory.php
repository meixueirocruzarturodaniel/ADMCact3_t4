<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DuenoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'nivel_de_paciencia' => fake()->numberBetween(10, 100),
        ];
    }
}