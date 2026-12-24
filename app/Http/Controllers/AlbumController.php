<?php
namespace App\Http\Controllers;
use App\Models\{Album, Artist};
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        return view('albums.index', ['albums' => Album::with('artist')->withCount('songs')->orderBy('title')->paginate(15)]);
    }

    public function create() { return $this->form(new Album); }
    public function edit(Album $album) { return $this->form($album); }

    private function form(Album $album)
    {
        return view('albums.form', ['album' => $album, 'artists' => Artist::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        Album::create($this->check($r));
        return redirect()->route('albums.index')->with('ok', 'Đã thêm album.');
    }

    public function update(Request $r, Album $album)
    {
        $data = $this->check($r);
        // đổi nghệ sĩ thì gỡ các bài cũ khỏi album
        if ($album->artist_id != $data['artist_id']) $album->songs()->update(['album_id' => null]);
        $album->update($data);
        return redirect()->route('albums.index')->with('ok', 'Đã cập nhật album.');
    }

    public function destroy(Album $album)
    {
        $album->delete();
        return back()->with('ok', 'Đã xóa album.');
    }

    private function check(Request $r): array
    {
        return $r->validate(['title' => 'required|max:255', 'artist_id' => 'required|exists:artists,id', 'year' => 'nullable|integer|between:1900,2030']);
    }
}
