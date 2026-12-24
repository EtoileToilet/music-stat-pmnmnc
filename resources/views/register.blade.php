@extends('layout')
@section('content')
<form method="post" class="mx-auto" style="max-width:360px">
    @csrf
    <h1 class="h3">Đăng ký</h1>
    <input class="form-control mb-2" name="name" value="{{ old('name') }}" placeholder="Họ tên" required>
    <input class="form-control mb-2" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Mật khẩu (từ 8 ký tự)" required>
    <input class="form-control mb-2" type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
    <button class="btn btn-primary">Đăng ký</button>
</form>
@endsection
