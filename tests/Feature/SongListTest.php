<?php
namespace Tests\Feature;
use App\Models\{Album, Artist, Song};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SongListTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_by_album_and_reverse_order(): void
    {
        $artist = Artist::create(['name' => 'A']);
        $album = Album::create(['artist_id' => $artist->id, 'title' => 'X']);
        foreach (['Alpha' => $album->id, 'Beta' => $album->id, 'Gamma' => null] as $title => $albumId) {
            Song::create(['artist_id' => $artist->id, 'album_id' => $albumId, 'title' => $title, 'genre' => 'pop',
                'year' => 2020, 'bpm' => 120, 'energy' => 50]);
        }
        $this->get("/?album=$album->id&dir=desc")->assertOk()
            ->assertSeeInOrder(['Beta', 'Alpha'])->assertDontSee('Gamma');
    }
}
