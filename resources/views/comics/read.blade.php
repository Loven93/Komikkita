@extends('layouts.app')
@section('title', $chapter->comic->title . ' - Chapter ' . $chapter->label())
@section('content')
<div class="text-center mb-3">
  <a href="{{ route('comics.show', $chapter->comic) }}" class="text-decoration-none">← {{ $chapter->comic->title }}</a>
  <h4>Chapter {{ $chapter->label() }}</h4>
  <span class="badge {{ $showAds ? 'text-bg-secondary' : 'text-bg-warning' }}">{{ $showAds ? 'Mode Free (dengan iklan)' : 'Mode Pro (tanpa iklan)' }}</span>
</div>
<div class="mx-auto" style="max-width:800px">
  @if($showAds)<div class="ad text-center p-4 mb-3 text-secondary">IKLAN — <a href="{{ route('plans.index') }}">Upgrade ke Pro</a> untuk membaca tanpa iklan</div>@endif
  @foreach($chapter->pages as $i => $pg)
    <img class="img-fluid d-block mx-auto mb-2" src="{{ $pg->url() }}" alt="Halaman {{ $pg->page_number }}" loading="lazy">
    @if($showAds && ($i + 1) % 2 === 0)<div class="ad text-center p-4 mb-2 text-secondary">IKLAN</div>@endif
  @endforeach
  <div class="d-flex justify-content-between mt-4">
    @if($prev)<a class="btn btn-outline-light" href="{{ route('chapters.read', $prev) }}">← Chapter {{ $prev->label() }}</a>@else<span></span>@endif
    @if($next)<a class="btn btn-warning" href="{{ route('chapters.read', $next) }}">Chapter {{ $next->label() }} →</a>@endif
  </div>
</div>
@endsection
