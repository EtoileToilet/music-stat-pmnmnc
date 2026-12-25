<?php
namespace Tests\Feature;
use App\Models\{Artist, Song};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_top_songs_are_ordered_by_popularity(): void
    {
        $artist = Artist::create(['name' => 'A']);
        foreach (['It nghe' => 10, 'Hot' => 90] as $title => $popularity) {
            Song::create(['artist_id' => $artist->id, 'title' => $title, 'genre' => 'pop',
                'year' => 2020, 'bpm' => 120, 'energy' => 50, 'popularity' => $popularity]);
        }
        $this->get('/stats')->assertOk()->assertSeeInOrder(['Hot', 'It nghe']);
    }
}
