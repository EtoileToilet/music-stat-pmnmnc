<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = ['artist_id', 'title', 'genre', 'year', 'bpm', 'energy', 'album_id', 'popularity', 'danceability', 'valence'];

    public function album() { return $this->belongsTo(Album::class); }

    public function artist() { return $this->belongsTo(Artist::class); }
}
