<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Episode;
use App\Models\Podcast;

class EpisodeSeeder extends Seeder
{
    public function run(): void
    {
        $podcast1 = Podcast::where('title', 'Tech Talks')->first();
        $podcast2 = Podcast::where('title', 'Code Masters')->first();
        $podcast3 = Podcast::where('title', 'Science Expliquée')->first();
        $podcast4 = Podcast::where('title', 'Histoire du Monde')->first();

        // Episodes de Tech Talks
        Episode::create([
            'podcast_id' => $podcast1->id,
            'title' => 'Episode 1 - L\'IA révolutionne le monde',
            'description' => 'Dans ce premier épisode, nous parlons de l\'impact de l\'IA sur la société.',
            'audio_file' => null,
            'duration' => 3600,
        ]);

        Episode::create([
            'podcast_id' => $podcast1->id,
            'title' => 'Episode 2 - Le cloud computing',
            'description' => 'Comprendre le cloud computing et ses applications.',
            'audio_file' => null,
            'duration' => 2800,
        ]);

        // Episodes de Code Masters
        Episode::create([
            'podcast_id' => $podcast2->id,
            'title' => 'Episode 1 - Clean Code',
            'description' => 'Comment écrire du code propre et maintenable.',
            'audio_file' => null,
            'duration' => 4200,
        ]);

        Episode::create([
            'podcast_id' => $podcast2->id,
            'title' => 'Episode 2 - Frameworks populaires',
            'description' => 'Les frameworks les plus utilisés en développement.',
            'audio_file' => null,
            'duration' => 3500,
        ]);

        // Episodes de Science Expliquée
        Episode::create([
            'podcast_id' => $podcast3->id,
            'title' => 'Episode 1 - Les trous noirs',
            'description' => 'Découvrez les mystères des trous noirs.',
            'audio_file' => null,
            'duration' => 3000,
        ]);

        Episode::create([
            'podcast_id' => $podcast3->id,
            'title' => 'Episode 2 - L\'évolution',
            'description' => 'Comprendre la théorie de l\'évolution de Darwin.',
            'audio_file' => null,
            'duration' => 3300,
        ]);

        // Episodes de Histoire du Monde
        Episode::create([
            'podcast_id' => $podcast4->id,
            'title' => 'Episode 1 - La Renaissance',
            'description' => 'L\'époque de la Renaissance en Europe.',
            'audio_file' => null,
            'duration' => 3700,
        ]);

        Episode::create([
            'podcast_id' => $podcast4->id,
            'title' => 'Episode 2 - La Révolution Française',
            'description' => 'Les causes et conséquences de la Révolution Française.',
            'audio_file' => null,
            'duration' => 4000,
        ]);
    }
}