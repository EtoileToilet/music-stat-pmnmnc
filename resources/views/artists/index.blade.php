@extends('layout')
@section('content')
<a class="btn btn-success mb-3" href="{{ route('artists.create') }}">Thêm nghệ sĩ</a>
<table class="table table-striped">
    <tr><th>Tên</th><th>Quốc gia</th><th>Số bài</th><th></th></tr>
    @foreach ($artists as $a)
    <tr><td>{{ $a->name }}</td><td>{{ $a->country }}</td><td>{{ $a->songs_count }}</td>
        <td><a class="btn btn-sm btn-warning" href="{{ route('artists.edit', $a) }}">Sửa</a>
        <form class="d-inline" method="post" action="{{ route('artists.destroy', $a) }}" onsubmit="return confirm('Xóa nghệ sĩ và toàn bộ bài hát của họ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Xóa</button></form></td></tr>
    @endforeach
</table>
{{ $artists->links('pagination::bootstrap-5') }}
@endsection
