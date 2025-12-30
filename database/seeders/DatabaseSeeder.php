<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@hyperscans.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_admin' => true,
        ]);

        // Create Normal User
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@hyperscans.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_admin' => false,
        ]);

        // Genres
        $genres = [
            ['name' => 'Action', 'slug' => 'action'],
            ['name' => 'Adventure', 'slug' => 'adventure'],
            ['name' => 'Comedy', 'slug' => 'comedy'],
            ['name' => 'Drama', 'slug' => 'drama'],
            ['name' => 'Fantasy', 'slug' => 'fantasy'],
            ['name' => 'Romance', 'slug' => 'romance'],
            ['name' => 'Sci-Fi', 'slug' => 'sci-fi'],
        ];

        foreach ($genres as $genre) {
            \App\Models\Genre::create($genre);
        }

        // Comics
        $comics = [
            [
                'title' => 'The Great Adventure',
                'slug' => 'the-great-adventure',
                'summary' => 'A young boy sets out on a journey to find the legendary treasure.',
                'status' => 'ongoing',
                'author' => 'John Doe',
                'cover_image' => 'https://placehold.co/400x600?text=Great+Adventure',
            ],
            [
                'title' => 'Space Odyssey',
                'slug' => 'space-odyssey',
                'summary' => 'Humanity explores the deepest corners of the universe.',
                'status' => 'completed',
                'author' => 'Jane Smith',
                'cover_image' => 'https://placehold.co/400x600?text=Space+Odyssey',
            ],
        ];

        foreach ($comics as $cData) {
            $comic = \App\Models\Comic::create($cData);
            
            // Attach random genres
            $genreIds = \App\Models\Genre::inRandomOrder()->limit(2)->pluck('id');
            $comic->genres()->attach($genreIds);

            // Create chapters
            for ($i = 1; $i <= 5; $i++) {
                $chapter = $comic->chapters()->create([
                    'chapter_number' => $i,
                    'title' => "Chapter $i: The Beginning",
                    'slug' => $comic->slug . "-chapter-$i",
                ]);

                // Create pages
                for ($p = 1; $p <= 10; $p++) {
                    $chapter->pages()->create([
                        'page_number' => $p,
                        'image_path' => "https://placehold.co/800x1200?text=Chapter+$i+Page+$p",
                    ]);
                }
            }
        }
    }
}
