<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Podcast;
use App\Models\Host;

class PodcastSeeder extends Seeder
{
    public function run(): void
    {
        $host1 = Host::where('user_id', 2)->first();
        $host2 = Host::where('user_id', 3)->first();

        // Podcasts du Host 1
        Podcast::create([
            'host_id' => $host1->id,
            'title' => 'Tech Talks',
            'description' => 'Un podcast sur les dernières technologies et innovations.',
            'category' => 'Technologie',
            'cover_image' => null,
        ]);

        Podcast::create([
            'host_id' => $host1->id,
            'title' => 'Code Masters',
            'description' => 'Discutons de programmation, de développement et de best practices.',
            'category' => 'Technologie',
            'cover_image' => null,
        ]);

        // Podcasts du Host 2
        Podcast::create([
            'host_id' => $host2->id,
            'title' => 'Science Expliquée',
            'description' => 'Comprendre la science de manière simple et amusante.',
            'category' => 'Éducation',
            'cover_image' => null,
        ]);

        Podcast::create([
            'host_id' => $host2->id,
            'title' => 'Histoire du Monde',
            'description' => 'Les grands événements historiques expliqués en détail.',
            'category' => 'Éducation',
            'cover_image' => null,
        ]);
    }
}