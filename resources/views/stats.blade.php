@extends('layout')
@section('content')
<div class="row">
    <div class="col-md-6"><h2 class="h5">Số bài theo thể loại</h2><canvas id="count"></canvas></div>
    <div class="col-md-6"><h2 class="h5">BPM trung bình theo thể loại</h2><canvas id="bpm"></canvas></div>
    <div class="col-md-6"><h2 class="h5 mt-4">Energy trung bình theo năm</h2><canvas id="energy"></canvas></div>
    <div class="col-md-6"><h2 class="h5 mt-4">Phân bố BPM (nhóm 20)</h2><canvas id="tempo"></canvas></div>
    <div class="col-12"><h2 class="h5 mt-4">10 bài phổ biến nhất</h2><ol>
        @foreach ($top as $s) <li><a href="{{ route('songs.show', $s) }}">{{ $s->title }}</a> - {{ $s->artist->name }} ({{ $s->popularity }})</li> @endforeach
    </ol></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
for (const [id, data] of Object.entries({ count: @json($count), bpm: @json($bpm), energy: @json($energy), tempo: @json($tempo) })) {
    new Chart(document.getElementById(id), {
        type: 'bar',
        data: { labels: Object.keys(data), datasets: [{ data: Object.values(data) }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
}
</script>
@endsection
