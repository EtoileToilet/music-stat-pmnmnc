<?php
use App\Http\Controllers\{AlbumController, ArtistController, AuthController, SongController};
use Illuminate\Support\Facades\Route;

Route::get('/', [SongController::class, 'index'])->name('songs.index');
Route::get('/stats', [SongController::class, 'stats'])->name('stats');
Route::get('/compare', [SongController::class, 'compare'])->name('compare');
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::view('/register', 'register')->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('songs', SongController::class)->except('index', 'show');
    Route::resource('artists', ArtistController::class)->except('show');
    Route::resource('albums', AlbumController::class)->except('show');
});

Route::get('/songs/{song}', [SongController::class, 'show'])->whereNumber('song')->name('songs.show');
