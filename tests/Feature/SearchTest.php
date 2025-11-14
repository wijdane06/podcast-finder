<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Host;
use App\Models\Podcast;
use App\Models\Episode;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    // Test rechercher des podcasts par titre
    public function test_can_search_podcasts_by_title()
    {
        $host = Host::factory()->for(User::factory()->create(['role' => 'host']))->create();
        Podcast::factory()->for($host)->create(['title' => 'Tech Talks']);
        Podcast::factory()->for($host)->create(['title' => 'Music Vibes']);

        $response = $this->getJson('/api/search/podcasts?q=Tech');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('podcasts'));
    }

    // Test rechercher des podcasts par catégorie
    public function test_can_search_podcasts_by_category()
    {
        $host = Host::factory()->for(User::factory()->create(['role' => 'host']))->create();
        Podcast::factory()->for($host)->create(['category' => 'Technologie']);
        Podcast::factory()->for($host)->create(['category' => 'Musique']);

        $response = $this->getJson('/api/search/podcasts?category=Technologie');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('podcasts'));
    }

    // Test rechercher des épisodes par titre
    public function test_can_search_episodes_by_title()
    {
        $host = Host::factory()->for(User::factory()->create(['role' => 'host']))->create();
        $podcast = Podcast::factory()->for($host)->create();
        Episode::factory()->for($podcast)->create(['title' => 'Episode 1']);
        Episode::factory()->for($podcast)->create(['title' => 'Episode 2']);

        $response = $this->getJson('/api/search/episodes?q=Episode 1');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('episodes'));
    }
}