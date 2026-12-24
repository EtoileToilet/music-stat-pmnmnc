@extends('layout')
@section('content')
<form class="row g-2 mb-3">
    @foreach (['a', 'b'] as $k)
    <div class="col-md-5"><select class="form-select" name="{{ $k }}">
        @foreach ($songs as $s) <option value="{{ $s->id }}" @selected(request($k) == $s->id)>{{ $s->title }} - {{ $s->artist->name }}</option> @endforeach
    </select></div>
    @endforeach
    <div class="col-md-2"><button class="btn btn-primary w-100">So sánh</button></div>
</form>
@if ($picked->count())
<p>@foreach ($picked as $s) <b>{{ $s->title }}</b>: {{ $s->bpm }} BPM, năm {{ $s->year }}<br> @endforeach</p>
<div style="max-width:520px"><canvas id="radar"></canvas></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
new Chart(document.getElementById('radar'), {
    type: 'radar',
    data: { labels: ['Energy', 'Danceability', 'Valence', 'Phổ biến'],
        datasets: {{ Js::from($picked->map(fn ($s) => ['label' => $s->title, 'data' => [$s->energy, $s->danceability, $s->valence, $s->popularity]])) }} },
    options: { scales: { r: { min: 0, max: 100 } } }
});
</script>
@endif
@endsection
