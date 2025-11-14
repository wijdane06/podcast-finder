<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EpisodeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'podcast_id' => null, // On va l'assigner dans le seeder
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
        ];
    }
}