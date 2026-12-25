@extends('layout')
@section('content')
<form method="post" action="{{ route('playlists.store') }}" class="d-flex gap-2 mb-3">@csrf
    <input class="form-control" name="name" placeholder="Tên playlist mới" required><button class="btn btn-success">Tạo</button>
</form>
@forelse ($playlists as $p)
<div class="card mb-3"><div class="card-body">
    <div class="d-flex gap-2 mb-2">
        <form method="post" action="{{ route('playlists.update', $p) }}" class="d-flex gap-2 flex-grow-1">@csrf @method('PUT')
            <input class="form-control" name="name" value="{{ $p->name }}" required><button class="btn btn-warning text-nowrap">Đổi tên</button></form>
        <form method="post" action="{{ route('playlists.destroy', $p) }}" onsubmit="return confirm('Xóa playlist?')">@csrf @method('DELETE')<button class="btn btn-danger">Xóa</button></form>
    </div>
    @foreach ($p->songs as $s)
        <form method="post" action="{{ route('playlists.remove', [$p, $s->id]) }}" class="d-flex justify-content-between mb-1">@csrf @method('DELETE')
            <a href="{{ route('songs.show', $s) }}">{{ $s->title }} - {{ $s->artist->name }}</a><button class="btn btn-sm btn-outline-danger">Bỏ</button></form>
    @endforeach
</div></div>
@empty <p>Chưa có playlist nào.</p>
@endforelse
@endsection
