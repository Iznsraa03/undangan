<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\Wish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sample Guest
        $guest = Guest::create([
            'name' => 'John Doe',
            'slug' => 'john-doe',
            'phone_number' => '628123456789',
            'is_invited' => true,
        ]);

        // Sample Wishes
        Wish::create([
            'guest_id' => $guest->id,
            'name' => 'Jane Smith',
            'message' => 'Selamat ya Romeo & Juliet! Semoga samawa selamanya. ❤️',
            'is_visible' => true,
        ]);

        Wish::create([
            'name' => 'Budi Santoso',
            'message' => 'Lancar sampai hari H! Gak sabar nunggu pestanya. ✨',
            'is_visible' => true,
        ]);
        
        $this->command->info('Seeding completed! Try: /to/john-doe');
    }
}
