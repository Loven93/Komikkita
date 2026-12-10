<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'KomikKita')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root{--kk-bg:#0b0c10;--kk-card:#15171e;--kk-line:#23262f;--kk-accent:#ffc42e}
    body{background:var(--kk-bg)}
    .kk-nav{background:rgba(11,12,16,.92);backdrop-filter:blur(8px);border-bottom:1px solid var(--kk-line);position:sticky;top:0;z-index:50}
    .kk-brand{font-weight:800;font-size:1.35rem;letter-spacing:-.5px;color:#fff;text-decoration:none}
    .kk-brand b{color:var(--kk-accent)}
    .kk-link{color:#e8e8ec;text-decoration:none;font-weight:600;padding:.4rem .9rem;border-radius:999px}
    .kk-link:hover,.kk-link.active{color:var(--kk-accent)}
    .kk-icon{width:40px;height:40px;border-radius:50%;background:#1c1f27;border:0;color:#fff;display:inline-flex;align-items:center;justify-content:center}
    .kk-icon:hover{background:#262a35}
    .kk-footer{background:#08090c;border-top:1px solid var(--kk-line)}
    .kk-fhead{color:#fff;font-weight:700;font-size:.9rem;margin-bottom:.75rem}
    .kk-footer a:not(.kk-brand){display:block;color:#9aa0ad;text-decoration:none;font-size:.92rem;padding:.3rem 0}
    .kk-footer a:not(.kk-brand):hover{color:#fff}
    .kk-footer a.gold{color:var(--kk-accent)}
    .kk-fmuted{color:#b4b9c5}.kk-footer .kk-fmuted.small{color:#6f7480}
    .kk-fline{border-top:1px solid var(--kk-line)}
    .kk-footer a.kk-top{display:inline-block}
    .ad{background:repeating-linear-gradient(45deg,#2a2a2a,#2a2a2a 10px,#242424 10px,#242424 20px);border:1px dashed #666}
  </style>
  @stack('styles')
</head>
<body>
<header class="kk-nav">
  <div class="container d-flex align-items-center py-2 gap-3">
    <a class="kk-brand" href="{{ route('comics.index') }}">Komik<b>Kita</b></a>
    <nav class="d-none d-md-flex mx-auto gap-2">
      <a class="kk-link {{ request()->routeIs('comics.*') ? 'active' : '' }}" href="{{ route('comics.index') }}">Komik</a>
      <a class="kk-link {{ request()->routeIs('plans.*') ? 'active' : '' }}" href="{{ route('plans.index') }}">Premium</a>
      @auth<a class="kk-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Langganan</a>@endauth
      @if(auth()->user()?->is_admin)<a class="kk-link" href="{{ route('admin.dashboard') }}">Admin</a>@endif
    </nav>
    <div class="d-flex align-items-center gap-2 ms-auto ms-md-0">
      <button class="kk-icon" type="button" data-bs-toggle="collapse" data-bs-target="#cari" aria-label="Cari"><i class="bi bi-search"></i></button>
      @auth
      <div class="dropdown">
        <button class="kk-icon" data-bs-toggle="dropdown" aria-label="Akun"><i class="bi bi-person"></i></button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li class="dropdown-header">{{ auth()->user()->name }}
            <span class="badge {{ auth()->user()->role === 'pro' ? 'text-bg-warning' : 'text-bg-secondary' }}">{{ strtoupper(auth()->user()->role) }}</span></li>
          <li><a class="dropdown-item" href="{{ route('profile') }}">Profil dan riwayat</a></li>
          <li><a class="dropdown-item d-md-none" href="{{ route('plans.index') }}">Premium</a></li>
          @if(auth()->user()->is_admin)<li><a class="dropdown-item d-md-none" href="{{ route('admin.dashboard') }}">Admin</a></li>@endif
          <li><hr class="dropdown-divider"></li>
          <li><form method="post" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger">Keluar</button></form></li>
        </ul>
      </div>
      @else
      <a class="btn btn-sm btn-outline-light rounded-pill" href="{{ route('login') }}">Masuk</a>
      <a class="btn btn-sm btn-warning rounded-pill" href="{{ route('register') }}">Daftar</a>
      @endauth
    </div>
  </div>
  <div class="collapse border-top border-secondary-subtle" id="cari"><div class="container py-2">
    <form action="{{ route('comics.index') }}" method="get" class="d-flex gap-2">
      <input class="form-control rounded-pill" name="q" value="{{ request('q') }}" placeholder="Cari judul komik...">
      <button class="btn btn-warning rounded-pill px-4">Cari</button>
    </form></div></div>
</header>
<main class="container py-4" style="min-height:60vh">
  @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
<footer class="kk-footer mt-5">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <a class="kk-brand" href="{{ route('comics.index') }}">Komik<b>Kita</b></a>
        <p class="mt-3 mb-0 kk-fmuted" style="max-width:300px">Baca manga, manhwa, dan manhua. Berlangganan Pro lewat Virtual Account atau QRIS dan nikmati bacaan tanpa iklan.</p>
      </div>
      <div class="col-6 col-lg-2 offset-lg-1">
        <div class="kk-fhead">Jelajahi</div>
        <a href="{{ route('comics.index') }}">Komik</a>
        <a href="{{ route('comics.index', ['tab' => 'harian']) }}">Rank Harian</a>
        <a href="{{ route('comics.index', ['tab' => 'mingguan']) }}">Rank Mingguan</a>
        <a href="{{ route('comics.index', ['tab' => 'all']) }}">Rank All Time</a>
      </div>
      <div class="col-6 col-lg-2">
        <div class="kk-fhead">Akun</div>
        <a class="gold" href="{{ route('plans.index') }}">Premium</a>
        @auth
          <a href="{{ route('profile') }}">Profil</a>
          <a href="{{ route('profile') }}">Riwayat transaksi</a>
        @else
          <a href="{{ route('login') }}">Masuk</a>
          <a href="{{ route('register') }}">Daftar</a>
        @endauth
      </div>
      <div class="col-6 col-lg-2">
        <div class="kk-fhead">Bantuan</div>
        <a href="{{ route('plans.index') }}">Paket dan harga</a>
        <a href="{{ route('plans.index') }}">Cara pembayaran</a>
      </div>
    </div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-4 mt-4 kk-fline">
      <span class="kk-fmuted small">© {{ date('Y') }} KomikKita. Proyek praktikum Rekayasa Perangkat Lunak.</span>
      <a class="small kk-top" href="#">Kembali ke atas <i class="bi bi-arrow-up"></i></a>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
