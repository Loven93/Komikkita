@extends('layouts.app')
@section('title', $comic->title)
@section('content')
<div class="row g-4">
  <div class="col-md-3"><img class="img-fluid rounded" src="{{ $comic->coverUrl() }}" alt="{{ $comic->title }}"></div>
  <div class="col-md-9">
    <h2>{{ $comic->title }}</h2>
    <span class="badge text-bg-secondary">{{ $comic->type }}</span> <span class="badge text-bg-info">{{ $comic->status }}</span>
    <p class="mt-3">{{ $comic->synopsis ?: 'Belum ada sinopsis.' }}</p>
    <h5 class="mt-4">Daftar Chapter</h5>
    <div class="list-group">
      @forelse($comic->chapters as $ch)
        <a class="list-group-item list-group-item-action d-flex justify-content-between" href="{{ route('chapters.read', $ch) }}">
          <span>Chapter {{ $ch->label() }} @if($ch->title) — {{ $ch->title }} @endif</span>
          <small class="text-secondary">{{ $ch->published_at?->format('d M Y') }}</small></a>
      @empty <div class="list-group-item">Belum ada chapter.</div> @endforelse
    </div>
    @guest <p class="mt-3 text-secondary">Masuk atau daftar untuk mulai membaca.</p> @endguest
  </div>
</div>
@endsection
