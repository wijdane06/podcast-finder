<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Host;
use App\Models\Podcast;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PodcastTest extends TestCase
{
    use RefreshDatabase;

    // Test lister les podcasts
    public function test_can_list_all_podcasts()
    {
        $host = Host::factory()->for(User::factory()->create(['role' => 'host']))->create();
        Podcast::factory()->for($host)->create();

        $response = $this->getJson('/api/podcasts');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'podcasts' => [
                '*' => ['id', 'title', 'description', 'category']
            ]
        ]);
    }

    // Test voir un podcast
    public function test_can_show_podcast()
    {
        $host = Host::factory()->for(User::factory()->create(['role' => 'host']))->create();
        $podcast = Podcast::factory()->for($host)->create();

        $response = $this->getJson('/api/podcasts/' . $podcast->id);

        $response->assertStatus(200);
        $response->assertJson([
            'podcast' => [
                'id' => $podcast->id,
                'title' => $podcast->title,
            ]
        ]);
    }

    // Test créer un podcast (Host)
    public function test_host_can_create_podcast()
    {
        $user = User::factory()->create(['role' => 'host']);
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/podcasts', [
                             'title' => 'Mon Podcast',
                             'description' => 'Description du podcast',
                             'category' => 'Technologie',
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('podcasts', [
            'title' => 'Mon Podcast',
        ]);
    }

    // Test créer un podcast (User simple - devrait échouer)
    public function test_user_cannot_create_podcast()
    {
        $user = User::factory()->create(['role' => 'user']);
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/podcasts', [
                             'title' => 'Mon Podcast',
                             'description' => 'Description du podcast',
                             'category' => 'Technologie',
                         ]);

        $response->assertStatus(403);
    }

    // Test modifier un podcast
    public function test_host_can_update_podcast()
    {
        $user = User::factory()->create(['role' => 'host']);
        $host = Host::factory()->for($user)->create();
        $podcast = Podcast::factory()->for($host)->create();

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->putJson('/api/podcasts/' . $podcast->id, [
                             'title' => 'Podcast Modifié',
                             'description' => 'Nouvelle description',
                             'category' => 'Musique',
                         ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('podcasts', [
            'id' => $podcast->id,
            'title' => 'Podcast Modifié',
        ]);
    }

    // Test supprimer un podcast
    public function test_host_can_delete_podcast()
    {
        $user = User::factory()->create(['role' => 'host']);
        $host = Host::factory()->for($user)->create();
        $podcast = Podcast::factory()->for($host)->create();

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->deleteJson('/api/podcasts/' . $podcast->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('podcasts', [
            'id' => $podcast->id,
        ]);
    }
}