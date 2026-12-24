@extends('layout')
@section('content')
<h1 class="h3">{{ $song->title }}</h1>
<p>{{ $song->artist->name }} · {{ $song->album?->title ?? 'Không có album' }} · {{ $song->genre }} · {{ $song->year }} · {{ $song->bpm }} BPM</p>
<div class="row">
    <div class="col-md-6"><canvas id="radar"></canvas></div>
    <div class="col-md-6"><h2 class="h5">Bài tương tự</h2><ul class="list-group">
        @foreach ($similar as $s) <li class="list-group-item"><a href="{{ route('songs.show', $s) }}">{{ $s->title }}</a> - {{ $s->artist->name }}</li> @endforeach
    </ul></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
new Chart(document.getElementById('radar'), {
    type: 'radar',
    data: { labels: ['Energy', 'Danceability', 'Valence', 'Phổ biến'],
        datasets: [{ label: 'Chỉ số', data: {{ Js::from([$song->energy, $song->danceability, $song->valence, $song->popularity]) }} }] },
    options: { scales: { r: { min: 0, max: 100 } } }
});
</script>
@endsection
