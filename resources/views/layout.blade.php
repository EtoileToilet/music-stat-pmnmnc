<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Music Stats</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar bg-dark" data-bs-theme="dark"><div class="container justify-content-start gap-3">
    <a class="navbar-brand" href="/">Music Stats</a>
    <a class="nav-link text-white" href="{{ route('stats') }}">Thống kê</a>
    <a class="nav-link text-white" href="{{ route('compare') }}">So sánh</a>
    @auth <a class="nav-link text-white" href="{{ route('playlists.index') }}">Playlist</a> @endauth
    @can('admin')
        <a class="nav-link text-white" href="{{ route('artists.index') }}">Nghệ sĩ</a>
        <a class="nav-link text-white" href="{{ route('albums.index') }}">Album</a>
    @endcan
    @auth
        <form class="ms-auto" method="post" action="{{ route('logout') }}">@csrf <button class="btn btn-sm btn-outline-light">Đăng xuất</button></form>
    @else
        <a class="nav-link text-white ms-auto" href="{{ route('login') }}">Đăng nhập</a>
        <a class="nav-link text-white" href="{{ route('register') }}">Đăng ký</a>
    @endauth
</div></nav>
<main class="container py-4">
    @if (session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    @yield('content')
</main>
</body>
</html>
