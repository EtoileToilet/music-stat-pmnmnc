@extends('layout')
@section('content')
<form method="post" class="mx-auto" style="max-width:360px">
    @csrf
    <h1 class="h3">Đăng nhập</h1>
    <input class="form-control mb-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Mật khẩu" required>
    <button class="btn btn-primary">Đăng nhập</button>
</form>
@endsection
