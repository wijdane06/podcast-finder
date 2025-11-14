<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Host;
use App\Models\Podcast;
use App\Models\Episode;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EpisodeTest extends TestCase
{
    use RefreshDatabase;

    // Test lister les épisodes d'un podcast
    public function test_can_list_episodes_by_podcast()
    {
        $host = Host::factory()->for(User::factory()->create(['role' => 'host']))->create();
        $podcast = Podcast::factory()->for($host)->create();
        Episode::factory()->for($podcast)->create();

        $response = $this->getJson('/api/podcasts/' . $podcast->id . '/episodes');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'episodes' => [
                '*' => ['id', 'title', 'description']
            ]
        ]);
    }

    // Test voir un épisode
    public function test_can_show_episode()
    {
        $host = Host::factory()->for(User::factory()->create(['role' => 'host']))->create();
        $podcast = Podcast::factory()->for($host)->create();
        $episode = Episode::factory()->for($podcast)->create();

        $response = $this->getJson('/api/episodes/' . $episode->id);

        $response->assertStatus(200);
        $response->assertJson([
            'episode' => [
                'id' => $episode->id,
                'title' => $episode->title,
            ]
        ]);
    }

    // Test créer un épisode
    public function test_host_can_create_episode()
    {
        $user = User::factory()->create(['role' => 'host']);
        $host = Host::factory()->for($user)->create();
        $podcast = Podcast::factory()->for($host)->create();

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/podcasts/' . $podcast->id . '/episodes', [
                             'title' => 'Episode 1',
                             'description' => 'Description de l\'épisode',
                             'duration' => 3600,
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('episodes', [
            'title' => 'Episode 1',
        ]);
    }

    // Test modifier un épisode
    public function test_host_can_update_episode()
    {
        $user = User::factory()->create(['role' => 'host']);
        $host = Host::factory()->for($user)->create();
        $podcast = Podcast::factory()->for($host)->create();
        $episode = Episode::factory()->for($podcast)->create();

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->putJson('/api/episodes/' . $episode->id, [
                             'title' => 'Episode Modifié',
                             'description' => 'Nouvelle description',
                         ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('episodes', [
            'id' => $episode->id,
            'title' => 'Episode Modifié',
        ]);
    }

    // Test supprimer un épisode
    public function test_host_can_delete_episode()
    {
        $user = User::factory()->create(['role' => 'host']);
        $host = Host::factory()->for($user)->create();
        $podcast = Podcast::factory()->for($host)->create();
        $episode = Episode::factory()->for($podcast)->create();

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->deleteJson('/api/episodes/' . $episode->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('episodes', [
            'id' => $episode->id,
        ]);
    }
}