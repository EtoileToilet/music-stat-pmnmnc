<?php
namespace Tests\Feature;
use App\Models\{Artist, Playlist, Song, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaylistTest extends TestCase
{
    use RefreshDatabase;

    public function test_playlist_belongs_to_its_owner(): void
    {
        $artist = Artist::create(['name' => 'A']);
        $song = Song::create(['artist_id' => $artist->id, 'title' => 'T', 'genre' => 'pop', 'year' => 2020, 'bpm' => 120, 'energy' => 50]);
        [$a, $b] = User::factory(2)->create()->all();
        $this->actingAs($a)->post('/playlists', ['name' => 'Cua A']);
        $id = Playlist::first()->id;
        $this->post("/playlists/$id/songs", ['song_id' => $song->id]);
        $this->post("/playlists/$id/songs", ['song_id' => $song->id]);
        $this->assertDatabaseCount('playlist_song', 1);
        $this->get('/playlists')->assertOk()->assertSee('Cua A');
        $this->get("/songs/$song->id")->assertOk();
        $this->actingAs($b)->delete("/playlists/$id")->assertForbidden();
    }
}
