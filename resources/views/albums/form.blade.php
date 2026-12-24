@extends('layout')
@section('content')
<h1 class="h3">{{ $album->exists ? 'Sửa album' : 'Thêm album' }}</h1>
<form method="post" action="{{ $album->exists ? route('albums.update', $album) : route('albums.store') }}">
    @csrf
    @if ($album->exists) @method('PUT') @endif
    <input class="form-control mb-2" name="title" value="{{ old('title', $album->title) }}" placeholder="Tên album" required>
    <select class="form-select mb-2" name="artist_id">
        @foreach ($artists as $a) <option value="{{ $a->id }}" @selected(old('artist_id', $album->artist_id) == $a->id)>{{ $a->name }}</option> @endforeach
    </select>
    <input class="form-control mb-2" name="year" value="{{ old('year', $album->year) }}" placeholder="Năm">
    <button class="btn btn-primary">Lưu</button>
</form>
@endsection
