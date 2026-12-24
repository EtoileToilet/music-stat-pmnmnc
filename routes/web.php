<?php
use App\Http\Controllers\{ArtistController, AuthController, SongController};
use Illuminate\Support\Facades\Route;

Route::get('/', [SongController::class, 'index'])->name('songs.index');
Route::get('/stats', [SongController::class, 'stats'])->name('stats');
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('songs', SongController::class)->except('index', 'show');
    Route::resource('artists', ArtistController::class)->except('show');
});
