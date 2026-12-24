<?php
namespace App\Console\Commands;

use App\Models\{Artist, Song};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSongs extends Command
{
    protected $signature = 'songs:import {file} {--limit=500}';
    protected $description = 'Nhập bài hát từ file CSV Spotify';

    public function handle(): int
    {
        $path = $this->argument('file');
        if (! is_file($path)) {
            $this->error("Không tìm thấy file $path");
            return self::FAILURE;
        }

        $f = fopen($path, 'r');
        $header = fgetcsv($f, escape: '');
        $need = ['track_name', 'track_artist', 'track_album_release_date', 'playlist_genre', 'energy', 'tempo', 'track_album_name', 'track_popularity', 'danceability', 'valence'];
        if ($missing = array_diff($need, $header)) {
            $this->error('File thiếu cột: ' . implode(', ', $missing));
            return self::FAILURE;
        }

        $rows = [];
        while (($line = fgetcsv($f, escape: '')) !== false) {
            if (count($line) !== count($header)) continue;
            $r = array_combine($header, $line);
            if ($r['track_name'] && $r['track_artist'] && $r['tempo'] >= 30) $rows[] = $r;
        }
        fclose($f);
        shuffle($rows); // lấy ngẫu nhiên để đủ các thể loại

        DB::transaction(function () use ($rows) {
            Artist::query()->delete(); // xóa dữ liệu cũ (bài hát bị xóa theo)
            foreach (array_slice($rows, 0, (int) $this->option('limit')) as $r) {
                $artist = Artist::firstOrCreate(['name' => $r['track_artist']]);
                $year = (int) substr($r['track_album_release_date'], 0, 4);
                $album = \App\Models\Album::firstOrCreate(['artist_id' => $artist->id, 'title' => $r['track_album_name']], ['year' => $year]);
                Song::firstOrCreate(
                    ['artist_id' => $artist->id, 'title' => $r['track_name']],
                    [
                        'genre' => $r['playlist_genre'],
                        'year' => (int) substr($r['track_album_release_date'], 0, 4),
                        'bpm' => (int) round($r['tempo']),
                        'energy' => (int) round($r['energy'] * 100),
                        'album_id' => $album->id,
                        'popularity' => (int) $r['track_popularity'],
                        'danceability' => (int) round($r['danceability'] * 100),
                        'valence' => (int) round($r['valence'] * 100),
                    ]
                );
            }
        });

        $this->info('Đã nhập ' . Song::count() . ' bài hát.');
        return self::SUCCESS;
    }
}