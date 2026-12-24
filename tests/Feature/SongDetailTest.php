<?php
namespace Tests\Feature;
use App\Models\{Artist, Song};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SongDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_lists_closest_songs_first(): void
    {
        $artist = Artist::create(['name' => 'A']);
        $make = fn ($title, $bpm) => Song::create(['artist_id' => $artist->id, 'title' => $title, 'genre' => 'pop',
            'year' => 2020, 'bpm' => $bpm, 'energy' => 50]);
        $song = $make('Goc', 120);
        $make('Xa', 180);
        $make('Gan', 122);
        $this->get("/songs/$song->id")->assertOk()->assertSeeInOrder(['Goc', 'Gan', 'Xa']);
        $this->get('/songs/999')->assertNotFound();
    }
}
