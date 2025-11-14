<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Host;
use App\Models\User;

class HostSeeder extends Seeder
{
    public function run(): void
    {
        // Host 1
        $host1User = User::where('email', 'host1@test.com')->first();
        Host::create([
            'user_id' => $host1User->id,
            'bio' => 'Je suis animateur de podcasts passionnants sur la technologie !',
        ]);

        // Host 2
        $host2User = User::where('email', 'host2@test.com')->first();
        Host::create([
            'user_id' => $host2User->id,
            'bio' => 'Animateur spécialisé dans les sujets éducatifs et scientifiques.',
        ]);
    }
}