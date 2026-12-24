<?php
namespace Tests\Feature;
use App\Models\{Artist, Song};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompareTest extends TestCase
{
    use RefreshDatabase;

    public function test_compare_two_songs(): void
    {
        $artist = Artist::create(['name' => 'A']);
        [$a, $b] = array_map(fn ($bpm) => Song::create(['artist_id' => $artist->id, 'title' => "Bai $bpm",
            'genre' => 'pop', 'year' => 2020, 'bpm' => $bpm, 'energy' => 50]), [111, 133]);
        $this->get('/compare')->assertOk()->assertDontSee('111 BPM');
        $this->get("/compare?a=$a->id&b=$b->id")->assertOk()->assertSee('111 BPM')->assertSee('133 BPM');
    }
}
