<?php
use App\Http\Controllers\{AlbumController, PlaylistController, ArtistController, AuthController, SongController};
use Illuminate\Support\Facades\Route;

Route::get('/', [SongController::class, 'index'])->name('songs.index');
Route::get('/stats', [SongController::class, 'stats'])->name('stats');
Route::get('/compare', [SongController::class, 'compare'])->name('compare');
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/compare', [SongController::class, 'compare'])->name('compare');
Route::middleware('auth')->group(function () {
    Route::resource('playlists', PlaylistController::class)->only('index', 'store', 'update', 'destroy');
    Route::post('/playlists/{playlist}/songs', [PlaylistController::class, 'add'])->name('playlists.add');
    Route::delete('/playlists/{playlist}/songs/{song}', [PlaylistController::class, 'remove'])->name('playlists.remove');
});
Route::view('/register', 'register')->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('songs', SongController::class)->except('index', 'show');
    Route::resource('artists', ArtistController::class)->except('show');
    Route::resource('albums', AlbumController::class)->except('show');
});

Route::get('/songs/{song}', [SongController::class, 'show'])->whereNumber('song')->name('songs.show');
