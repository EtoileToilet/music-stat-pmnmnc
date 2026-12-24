@extends('layout')
@section('content')
<form class="row g-2 mb-3">
    <div class="col-md-3"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Tìm tên bài"></div>
    <div class="col-md-2"><select class="form-select" name="genre"><option value="">Mọi thể loại</option>
        @foreach ($genres as $g) <option @selected(request('genre') == $g)>{{ $g }}</option> @endforeach</select></div>
    <div class="col-md-2"><select class="form-select" name="album"><option value="">Mọi album</option>
        @foreach ($albums as $al) <option value="{{ $al->id }}" @selected(request('album') == $al->id)>{{ $al->title }} ({{ $al->artist->name }})</option> @endforeach</select></div>
    <div class="col-md-2"><select class="form-select" name="sort">
        @foreach (['title' => 'Tên', 'year' => 'Năm', 'bpm' => 'BPM', 'energy' => 'Energy'] as $k => $v)
            <option value="{{ $k }}" @selected(request('sort') == $k)>{{ $v }}</option>
        @endforeach</select></div>
    <div class="col-md-2"><select class="form-select" name="dir">
        <option value="asc">Tăng dần</option>
        <option value="desc" @selected(request('dir') == 'desc')>Giảm dần</option></select></div>
    <div class="col-md-1"><button class="btn btn-primary w-100">Lọc</button></div>
</form>
@can('admin') <a class="btn btn-success mb-3" href="{{ route('songs.create') }}">Thêm bài hát</a> @endcan
<div class="table-responsive"><table class="table table-striped">
    <tr><th>Tên</th><th>Nghệ sĩ</th><th>Album</th><th>Thể loại</th><th>Năm</th><th>BPM</th><th>Energy</th><th></th></tr>
    @forelse ($songs as $s)
    <tr><td><a href="{{ route('songs.show', $s) }}">{{ $s->title }}</a></td><td>{{ $s->artist->name }}</td><td>{{ $s->album?->title }}</td><td>{{ $s->genre }}</td><td>{{ $s->year }}</td><td>{{ $s->bpm }}</td><td>{{ $s->energy }}</td>
        <td class="text-nowrap">@can('admin')
            <a class="btn btn-sm btn-warning" href="{{ route('songs.edit', $s) }}">Sửa</a>
            <form class="d-inline" method="post" action="{{ route('songs.destroy', $s) }}" onsubmit="return confirm('Xóa bài này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Xóa</button></form>
        @endcan</td></tr>
    @empty <tr><td colspan="8">Không có bài hát nào.</td></tr>
    @endforelse
</table></div>
{{ $songs->links('pagination::bootstrap-5') }}
@endsection
