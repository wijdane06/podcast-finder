<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null, // On va l'assigner dans le seeder
            'bio' => $this->faker->paragraph(),
        ];
    }
}