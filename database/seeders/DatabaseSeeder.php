<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Event;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'Lisa',
            'email' => 'lisa@example.com',
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $sport = Category::create(['name' => 'Sport']);
        $games = Category::create(['name' => 'Games']);

        Event::create([
            'user_id' => $user->id,
            'category_id' => $sport->id,
            'title' => 'Voetballen in het park',
            'description' => 'Samen een potje voetballen.',
            'city' => 'rotterdam',
            'starts_at' => '2027-01-15 14:00',
        ]);

        Event::create([
            'user_id' => $user->id,
            'category_id' => $sport->id,
            'title' => 'Nieuwjaar Pilates',
            'description' => 'Pilates sessie door Lia',
            'city' => 'Delft',
            'starts_at' => '2027-01-01 10:00',
        ]);

        Event::create([
            'user_id' => $user->id,
            'category_id' => $games->id,
            'title' => 'Catan spel',
            'description' => 'Catan spelen voor fans',
            'city' => 'Den haag',
            'starts_at' => '2027-01-11 10:00',
        ]);
    }
}
