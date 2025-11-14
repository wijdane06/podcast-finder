<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PodcastFactory extends Factory
{
    public function definition(): array
    {
        return [
            'host_id' => null, // On va l'assigner dans le seeder
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(5),
            'category' => $this->faker->word(),
        ];
    }
}