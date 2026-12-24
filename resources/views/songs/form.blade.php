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
    @foreach (['title' => 'Tên bài', 'genre' => 'Thể loại', 'year' => 'Năm', 'bpm' => 'BPM', 'energy' => 'Energy (0-100)'] as $f => $label)
        <label class="form-label">{{ $label }}</label>
        <input class="form-control mb-2" name="{{ $f }}" value="{{ old($f, $song->$f) }}" required>
    @endforeach
    <button class="btn btn-primary">Lưu</button>
</form>
@endsection
