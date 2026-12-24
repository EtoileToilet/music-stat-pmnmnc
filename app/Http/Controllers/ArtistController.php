<?php
namespace App\Http\Controllers;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        return view('artists.index', ['artists' => Artist::withCount('songs')->orderBy('name')->paginate(15)]);
    }

    public function create() { return view('artists.form', ['artist' => new Artist]); }
    public function edit(Artist $artist) { return view('artists.form', compact('artist')); }

    public function store(Request $r)
    {
        Artist::create($this->check($r));
        return redirect()->route('artists.index')->with('ok', 'Đã thêm nghệ sĩ.');
    }

    public function update(Request $r, Artist $artist)
    {
        $artist->update($this->check($r, $artist->id));
        return redirect()->route('artists.index')->with('ok', 'Đã cập nhật nghệ sĩ.');
    }

    public function destroy(Artist $artist)
    {
        $artist->delete();
        return back()->with('ok', 'Đã xóa nghệ sĩ.');
    }

    private function check(Request $r, $id = null): array
    {
        return $r->validate(['name' => "required|max:255|unique:artists,name,$id", 'country' => 'nullable|max:100']);
    }
}
