@extends('layouts.app')
@section('title', 'Katalog Komik')

@push('styles')
<style>
  .hero{position:relative;border-radius:20px;padding:28px 0;background:radial-gradient(ellipse at 50% 0%,#1d2540 0%,#12141c 60%);border:1px solid var(--kk-line)}
  .strip{position:relative;display:flex;gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:14px calc(50% - 90px)}
  .strip::-webkit-scrollbar{display:none}
  .fc{flex:0 0 180px;scroll-snap-align:center;transition:transform .15s,opacity .15s;text-decoration:none;color:#fff}
  .cover{position:relative;border-radius:14px;overflow:hidden;background:#1c1f27;aspect-ratio:5/7}
  .cover img{width:100%;height:100%;object-fit:cover;display:block}
  .cover::after{content:"";position:absolute;inset:auto 0 0 0;height:45%;background:linear-gradient(transparent,rgba(0,0,0,.85))}
  .cover .ttl{position:absolute;left:10px;right:10px;bottom:8px;z-index:2;font-weight:700;font-size:.85rem;line-height:1.2}
  .bdg{position:absolute;z-index:3;font-size:.7rem;font-weight:700;padding:2px 8px;border-radius:8px;background:rgba(0,0,0,.65);color:#fff}
  .bdg.rt{top:8px;right:8px}.bdg.up{top:8px;left:8px;background:var(--kk-accent);color:#111}
  .nav-btn{position:absolute;top:50%;transform:translateY(-50%);z-index:5;width:40px;height:40px;border-radius:50%;border:0;background:rgba(0,0,0,.55);color:#fff}
  .nav-btn.l{left:12px}.nav-btn.r{right:12px}
  .tabs{display:flex;gap:8px;flex-wrap:wrap}
  .tabx{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:12px;background:#171a22;color:#d9dbe2;text-decoration:none;font-size:.9rem;border:1px solid var(--kk-line)}
  .tabx.on{background:var(--kk-accent);color:#111;font-weight:700;border-color:var(--kk-accent)}
  .gcard{text-decoration:none;color:#fff;display:block}
  .gcard .cover{transition:transform .15s}.gcard:hover .cover{transform:translateY(-4px)}
  .rank{position:absolute;left:8px;bottom:36px;z-index:3;font-size:1.6rem;font-weight:800;color:var(--kk-accent);text-shadow:0 2px 6px #000}
  .meta{font-size:.78rem;color:#9aa0ad}
  .sec-h{font-weight:700;font-size:1.15rem;margin:2rem 0 .9rem;display:flex;align-items:center;gap:8px}
  .ucard{background:#14161d;border:1px solid var(--kk-line);border-radius:16px;padding:8px;height:100%;display:flex;flex-direction:column}
  .ucover{position:relative;display:block;border-radius:12px;overflow:hidden;aspect-ratio:5/7;background:#1c1f27}
  .ucover>img:first-child{width:100%;height:100%;object-fit:cover;display:block}
  .ucover .flag{position:absolute;right:8px;bottom:8px;width:26px;height:26px;border-radius:50%;object-fit:cover;border:2px solid #fff}
  .ucover .bdg.up{top:8px;right:8px;left:auto;border-radius:8px;padding:3px 10px}
  .utitle{color:#fff;text-decoration:none;font-weight:600;font-size:.9rem;line-height:1.3;margin:10px 4px 8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.35em}
  .urows{display:grid;gap:6px;margin-top:auto}
  .urow{display:flex;justify-content:space-between;gap:8px;background:#1d2029;border-radius:8px;padding:7px 10px;color:#d4d7df;text-decoration:none;font-size:.8rem}
  .urow:hover{background:#262a35;color:#fff}
  .urow span:last-child{color:#fff;font-weight:600}
</style>
@endpush

@section('content')
@if($featured->isNotEmpty())
<section class="hero mb-4">
  <button class="nav-btn l" id="prev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
  <div class="strip" id="strip">
    @foreach($featured as $c)
    <a class="fc" href="{{ route('comics.show', $c) }}">
      <div class="cover">
        <img src="{{ $c->coverUrl() }}" alt="{{ $c->title }}" loading="lazy">
        @if($c->new_chapters_count > 0)<span class="bdg up">UP {{ $c->new_chapters_count }} Ch</span>@endif
        @if($c->rating)<span class="bdg rt"><i class="bi bi-star-fill text-warning"></i> {{ number_format($c->rating, 1) }}</span>@endif
        <div class="ttl">{{ $c->title }}</div>
      </div>
    </a>
    @endforeach
  </div>
  <button class="nav-btn r" id="next" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
</section>
@endif

@if($latest->isNotEmpty())
<div class="sec-h"><i class="bi bi-lightning-charge-fill text-warning"></i> Update Terbaru</div>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
  @foreach($latest as $c)<div class="col">@include('comics._card_update', ['c' => $c])</div>@endforeach
</div>
@endif
@if($fresh->isNotEmpty())
<div class="sec-h"><i class="bi bi-stars text-warning"></i> Baru Ditambahkan</div>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
  @foreach($fresh as $c)<div class="col">@include('comics._card_update', ['c' => $c])</div>@endforeach
</div>
@endif

<div class="sec-h">Semua Komik</div>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div class="tabs">
    @php $qs = request()->only('q','type'); @endphp
    <a class="tabx {{ $tab==='rekomendasi'?'on':'' }}" href="{{ route('comics.index', $qs) }}"><i class="bi bi-stars"></i> Rekomendasi</a>
    <a class="tabx {{ $tab==='harian'?'on':'' }}" href="{{ route('comics.index', $qs + ['tab'=>'harian']) }}"><i class="bi bi-calendar-day"></i> Rank Harian</a>
    <a class="tabx {{ $tab==='mingguan'?'on':'' }}" href="{{ route('comics.index', $qs + ['tab'=>'mingguan']) }}"><i class="bi bi-calendar-week"></i> Rank Mingguan</a>
    <a class="tabx {{ $tab==='all'?'on':'' }}" href="{{ route('comics.index', $qs + ['tab'=>'all']) }}"><i class="bi bi-trophy"></i> Rank All Time</a>
  </div>
  <div class="tabs">
    @foreach(['manga','manhwa','manhua'] as $t)
      <a class="tabx {{ request('type')===$t?'on':'' }}" href="{{ route('comics.index', array_filter(['q'=>request('q'),'tab'=>request('tab'),'type'=>request('type')===$t?null:$t])) }}">{{ ucfirst($t) }}</a>
    @endforeach
  </div>
</div>

@if(request('q'))<p class="text-secondary">Hasil untuk “{{ request('q') }}”</p>@endif

<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3">
  @forelse($comics as $i => $c)
  <div class="col"><a class="gcard" href="{{ route('comics.show', $c) }}">
    <div class="cover">
      <img src="{{ $c->coverUrl() }}" alt="{{ $c->title }}" loading="lazy">
      @if($c->new_chapters_count > 0)<span class="bdg up">UP {{ $c->new_chapters_count }} Ch</span>@endif
      @if($c->rating)<span class="bdg rt"><i class="bi bi-star-fill text-warning"></i> {{ number_format($c->rating, 1) }}</span>@endif
      @if($tab !== 'rekomendasi')<span class="rank">#{{ ($comics->currentPage()-1)*$comics->perPage() + $i + 1 }}</span>@endif
    </div>
    <div class="mt-2 small fw-semibold text-truncate">{{ $c->title }}</div>
    <div class="meta">{{ ucfirst($c->type) }} · {{ $c->status === 'completed' ? 'Tamat' : 'Berjalan' }}@if($tab !== 'rekomendasi') · {{ number_format($c->views_count) }} dibaca @endif</div>
  </a></div>
  @empty
  <p class="text-secondary">Komik tidak ditemukan.</p>
  @endforelse
</div>
<div class="mt-4">{{ $comics->links() }}</div>
@endsection

@push('scripts')
@if($featured->isNotEmpty())
<script>
(() => {
  const s = document.getElementById('strip');
  const orig = [...s.querySelectorAll('.fc')];
  const n = orig.length;

  // Gandakan item di kiri dan kanan agar bisa berputar tanpa ujung
  const clones = () => orig.map(el => { const c = el.cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.tabIndex = -1; return c; });
  s.prepend(...clones());
  s.append(...clones());
  const all = [...s.querySelectorAll('.fc')];
  const setW = () => all[n].offsetLeft - all[0].offsetLeft;       // lebar satu set item
  const centerOn = el => el.offsetLeft - (s.clientWidth - el.offsetWidth) / 2;

  const fx = () => {
    const c = s.getBoundingClientRect(), mid = c.left + c.width / 2;
    all.forEach(el => {
      const r = el.getBoundingClientRect();
      const k = Math.max(0, 1 - Math.abs(r.left + r.width / 2 - mid) / c.width * 2.4);
      el.style.transform = `scale(${0.86 + 0.16 * k})`;
      el.style.opacity = 0.5 + 0.5 * k;
    });
  };

  // Setelah scroll berhenti, loncat diam-diam ke set tengah dengan posisi visual yang sama
  let t;
  const recenter = () => {
    const w = setW();
    let x = s.scrollLeft;
    if (x < w * 0.5) x += w; else if (x > w * 1.5) x -= w; else return;
    s.style.scrollSnapType = 'none';
    s.scrollLeft = x;
    requestAnimationFrame(() => { s.style.scrollSnapType = ''; fx(); });
  };
  s.addEventListener('scroll', () => { fx(); clearTimeout(t); t = setTimeout(recenter, 120); }, {passive: true});
  addEventListener('resize', fx);

  s.style.scrollSnapType = 'none';
  s.scrollLeft = centerOn(all[n + Math.floor(n / 2)]);
  requestAnimationFrame(() => { s.style.scrollSnapType = ''; fx(); });

  const step = () => all[1].offsetLeft - all[0].offsetLeft;
  const go = d => s.scrollBy({left: d * step(), behavior: 'smooth'});
  prev.onclick = () => go(-1);
  next.onclick = () => go(1);

  // Geser otomatis tiap 3,5 detik; berhenti saat kursor di atas carousel atau layar disentuh
  let paused = false;
  const hero = s.parentElement;
  ['mouseenter', 'touchstart', 'focusin'].forEach(e => hero.addEventListener(e, () => paused = true, {passive: true}));
  ['mouseleave', 'touchend', 'focusout'].forEach(e => hero.addEventListener(e, () => paused = false, {passive: true}));
  setInterval(() => { if (!paused && !document.hidden) go(1); }, 3500);
})();
</script>
@endif
@endpush
