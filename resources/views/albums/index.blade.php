@extends('layout')
@section('content')
<a class="btn btn-success mb-3" href="{{ route('albums.create') }}">Thêm album</a>
<table class="table table-striped">
    <tr><th>Tên</th><th>Nghệ sĩ</th><th>Năm</th><th>Số bài</th><th></th></tr>
    @foreach ($albums as $a)
    <tr><td>{{ $a->title }}</td><td>{{ $a->artist->name }}</td><td>{{ $a->year }}</td><td>{{ $a->songs_count }}</td>
        <td><a class="btn btn-sm btn-warning" href="{{ route('albums.edit', $a) }}">Sửa</a>
        <form class="d-inline" method="post" action="{{ route('albums.destroy', $a) }}" onsubmit="return confirm('Xóa album này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Xóa</button></form></td></tr>
    @endforeach
</table>
{{ $albums->links('pagination::bootstrap-5') }}
@endsection
