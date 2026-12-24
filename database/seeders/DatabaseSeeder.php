<?php
namespace Database\Seeders;
use App\Models\{Artist, Song, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate(['is_admin' => true, 'name' => 'Admin', 'email' => 'admin@example.com', 'password' => Hash::make('password')]);

        // Dữ liệu giả để demo
        $genres = ['Pop', 'Rock', 'Ballad', 'EDM', 'Hip hop'];
        foreach (range(1, 10) as $a) {
            $artist = Artist::create(['name' => "Nghệ sĩ mẫu $a", 'country' => 'Việt Nam']);
            foreach (range(1, 12) as $s) {
                Song::create([
                    'artist_id' => $artist->id, 'title' => "Bài hát mẫu $a-$s",
                    'genre' => $genres[array_rand($genres)], 'year' => rand(2000, 2026),
                    'bpm' => rand(60, 180), 'energy' => rand(10, 100),
                    'popularity' => rand(0, 100), 'danceability' => rand(20, 95), 'valence' => rand(10, 95),
                ]);
            }
        }
    }
}
