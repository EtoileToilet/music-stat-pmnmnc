<?php
namespace App\Http\Controllers;
use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index()
    {
        return view('playlists', ['playlists' => Playlist::with('songs.artist')->where('user_id', auth()->id())->get()]);
    }

    public function store(Request $r)
    {
        Playlist::create($r->validate(['name' => 'required|max:100']) + ['user_id' => auth()->id()]);
        return back()->with('ok', 'Đã tạo playlist.');
    }

    public function update(Request $r, Playlist $playlist)
    {
        $this->own($playlist);
        $playlist->update($r->validate(['name' => 'required|max:100']));
        return back()->with('ok', 'Đã đổi tên.');
    }

    public function destroy(Playlist $playlist)
    {
        $this->own($playlist);
        $playlist->delete();
        return back()->with('ok', 'Đã xóa playlist.');
    }

    public function add(Request $r, Playlist $playlist)
    {
        $this->own($playlist);
        $data = $r->validate(['song_id' => 'required|exists:songs,id']);
        $playlist->songs()->syncWithoutDetaching($data['song_id']); // không thêm trùng
        return back()->with('ok', 'Đã thêm vào playlist.');
    }

    public function remove(Playlist $playlist, int $song)
    {
        $this->own($playlist);
        $playlist->songs()->detach($song);
        return back()->with('ok', 'Đã bỏ bài hát.');
    }

    // chỉ chủ playlist mới được thao tác
    private function own(Playlist $playlist): void
    {
        abort_unless($playlist->user_id === auth()->id(), 403);
    }
}
