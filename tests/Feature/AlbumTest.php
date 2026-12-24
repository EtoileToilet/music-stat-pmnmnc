<?php
namespace Tests\Feature;
use App\Models\{Album, Artist, Song, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlbumTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create()->forceFill(['is_admin' => true]));
    }

    public function test_admin_can_create_album(): void
    {
        $artist = Artist::create(['name' => 'A']);
        $this->post('/albums', ['title' => 'X', 'artist_id' => $artist->id]);
        $this->assertDatabaseCount('albums', 1);
        $this->get('/albums')->assertOk();
        $this->get('/songs/create')->assertOk();
    }

    public function test_song_cannot_use_another_artists_album(): void
    {
        $a = Artist::create(['name' => 'A']);
        $b = Artist::create(['name' => 'B']);
        $album = Album::create(['title' => 'X', 'artist_id' => $b->id]);
        $this->post('/songs', ['artist_id' => $a->id, 'album_id' => $album->id, 'title' => 'T', 'genre' => 'pop',
            'year' => 2020, 'bpm' => 120, 'energy' => 50, 'popularity' => 50, 'danceability' => 50, 'valence' => 50])
            ->assertSessionHasErrors('album_id');
        $this->assertSame(0, Song::count());
    }
}
