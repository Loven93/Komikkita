@php
  $flag = ['manhwa' => 'kr', 'manhua' => 'cn', 'manga' => 'jp'][$c->type] ?? 'id';
  $isNew = $c->created_at && $c->created_at->gte(now()->subDays(3));
@endphp
<div class="ucard">
  <a href="{{ route('comics.show', $c) }}" class="ucover">
    <img src="{{ $c->coverUrl() }}" alt="{{ $c->title }}" loading="lazy">
    @if($isNew)<span class="bdg up">BARU</span>
    @elseif($c->new_chapters_count > 0)<span class="bdg up">UP {{ $c->new_chapters_count }} Ch</span>@endif
    <img class="flag" src="https://flagcdn.com/w40/{{ $flag }}.png" alt="{{ $c->type }}" title="{{ ucfirst($c->type) }}">
  </a>
  <a href="{{ route('comics.show', $c) }}" class="utitle">{{ $c->title }}</a>
  <div class="urows">
    @forelse($c->chapters->take(2) as $ch)
      <a href="{{ route('chapters.read', $ch) }}" class="urow"><span>Chapter {{ $ch->label() }}</span>
        <span>{{ $ch->published_at->locale('id')->diffForHumans(['short' => true, 'parts' => 1, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}</span></a>
    @empty
      <span class="urow"><span>Belum ada chapter</span></span>
    @endforelse
  </div>
</div>
