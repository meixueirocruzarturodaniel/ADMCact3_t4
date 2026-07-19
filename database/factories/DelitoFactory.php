<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DelitoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->sentence(4),
            'gravedad' => fake()->randomElement(['Leve', 'Grave', 'Imperdonable']),
        ];
    }
}