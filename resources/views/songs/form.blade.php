@extends('layout')
@section('content')
<h1 class="h3">{{ $song->exists ? 'Sửa bài hát' : 'Thêm bài hát' }}</h1>
<form method="post" action="{{ $song->exists ? route('songs.update', $song) : route('songs.store') }}">
    @csrf
    @if ($song->exists) @method('PUT') @endif
    <label class="form-label">Nghệ sĩ</label>
    <select class="form-select mb-2" name="artist_id">
        @foreach ($artists as $a) <option value="{{ $a->id }}" @selected(old('artist_id', $song->artist_id) == $a->id)>{{ $a->name }}</option> @endforeach
    </select>
    @foreach (['title' => 'Tên bài', 'genre' => 'Thể loại', 'year' => 'Năm', 'bpm' => 'BPM', 'energy' => 'Energy (0-100)', 'popularity' => 'Độ phổ biến (0-100)', 'danceability' => 'Danceability (0-100)', 'valence' => 'Valence (0-100)'] as $f => $label)
        <label class="form-label">{{ $label }}</label>
        <input class="form-control mb-2" name="{{ $f }}" value="{{ old($f, $song->$f) }}" required>
    @endforeach
    <label class="form-label">Album</label>
    <select class="form-select mb-3" name="album_id"><option value="">Không có</option>
        @foreach ($albums as $al) <option value="{{ $al->id }}" @selected(old('album_id', $song->album_id) == $al->id)>{{ $al->title }} ({{ $al->artist->name }})</option> @endforeach
    </select>
    <button class="btn btn-primary">Lưu</button>
</form>
@endsection
