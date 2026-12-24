@extends('layout')
@section('content')
<h1 class="h3">{{ $artist->exists ? 'Sửa nghệ sĩ' : 'Thêm nghệ sĩ' }}</h1>
<form method="post" action="{{ $artist->exists ? route('artists.update', $artist) : route('artists.store') }}">
    @csrf
    @if ($artist->exists) @method('PUT') @endif
    <input class="form-control mb-2" name="name" value="{{ old('name', $artist->name) }}" placeholder="Tên" required>
    <input class="form-control mb-2" name="country" value="{{ old('country', $artist->country) }}" placeholder="Quốc gia">
    <button class="btn btn-primary">Lưu</button>
</form>
@endsection
