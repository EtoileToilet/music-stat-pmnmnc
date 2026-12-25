<?php
namespace App\Http\Controllers;
use App\Models\{Artist, Song};
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function index(Request $r)
    {
        $sort = in_array($r->sort, ['title', 'year', 'bpm', 'energy']) ? $r->sort : 'title';
        $songs = Song::with('artist', 'album')
            ->when($r->q, fn ($query, $q) => $query->where('title', 'like', "%$q%"))
            ->when($r->genre, fn ($query, $g) => $query->where('genre', $g))
            ->when($r->album, fn ($query, $a) => $query->where('album_id', $a))
            ->orderBy($sort, $r->dir === 'desc' ? 'desc' : 'asc')->paginate(15)->withQueryString();
        $genres = Song::distinct()->orderBy('genre')->pluck('genre');
        $albums = \App\Models\Album::with('artist')->orderBy('title')->get();
        return view('songs.index', compact('songs', 'genres', 'albums'));
    }

    public function show(Song $song)
    {
        // Bài tương tự: tổng độ chênh lệch 4 chỉ số càng nhỏ càng giống
        $similar = Song::with('artist')->whereKeyNot($song->id)
            ->orderByRaw('abs(bpm - ?) + abs(energy - ?) + abs(danceability - ?) + abs(valence - ?)',
                [$song->bpm, $song->energy, $song->danceability, $song->valence])
            ->limit(5)->get();
        return view('songs.show', compact('song', 'similar'));
    }

    public function compare(Request $r)
    {
        $songs = Song::with('artist')->orderBy('title')->get();
        $picked = collect([$r->a, $r->b])->map(fn ($id) => $songs->firstWhere('id', (int) $id))->filter()->values();
        return view('compare', compact('songs', 'picked'));
    }

    public function create() { return $this->form(new Song); }
    public function edit(Song $song) { return $this->form($song); }

    private function form(Song $song)
    {
        return view('songs.form', ['song' => $song, 'artists' => Artist::orderBy('name')->get(), 'albums' => \App\Models\Album::with('artist')->orderBy('title')->get()]);
    }

    public function store(Request $r)
    {
        Song::create($this->check($r));
        return redirect()->route('songs.index')->with('ok', 'Đã thêm bài hát.');
    }

    public function update(Request $r, Song $song)
    {
        $song->update($this->check($r));
        return redirect()->route('songs.index')->with('ok', 'Đã cập nhật bài hát.');
    }

    public function destroy(Song $song)
    {
        $song->delete();
        return back()->with('ok', 'Đã xóa bài hát.');
    }

    private function check(Request $r): array
    {
        return $r->validate([
            'title' => 'required|max:255',
            'artist_id' => 'required|exists:artists,id',
            'genre' => 'required|max:100',
            'year' => 'required|integer|between:1900,2030',
            'bpm' => 'required|integer|between:30,300',
            'energy' => 'required|integer|between:0,100',
            'popularity' => 'required|integer|between:0,100',
            'danceability' => 'required|integer|between:0,100',
            'valence' => 'required|integer|between:0,100',
            // album phải thuộc đúng nghệ sĩ đã chọn
            'album_id' => ['nullable', \Illuminate\Validation\Rule::exists('albums', 'id')->where('artist_id', $r->artist_id)],
        ]);
    }

    public function stats()
    {
        $count = Song::selectRaw('genre, count(*) as v')->groupBy('genre')->pluck('v', 'genre');
        $bpm = Song::selectRaw('genre, round(avg(bpm)) as v')->groupBy('genre')->pluck('v', 'genre');
        $energy = Song::selectRaw('year, round(avg(energy)) as v')->groupBy('year')->orderBy('year')->pluck('v', 'year');
        $tempo = Song::selectRaw('(bpm / 20) * 20 as b, count(*) as v')->groupBy('b')->orderBy('b')->pluck('v', 'b');
        $top = Song::with('artist')->orderByDesc('popularity')->limit(10)->get();
        return view('stats', compact('count', 'bpm', 'energy', 'tempo', 'top'));
    }
}
