@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<div class="card"><div class="card-body text-center" id="box">
  <h4>Pembayaran Paket {{ $trx->plan->name }}</h4>
  <div class="display-6 text-warning mb-2">Rp {{ number_format($trx->gross_amount, 0, ',', '.') }}</div>
  <div class="text-secondary small mb-3">Order {{ $trx->order_id }}</div>

  @if($trx->status === 'settlement')
    <div class="alert alert-success"><h5>Pembayaran berhasil 🎉</h5>Akun kamu sekarang <strong>Pro</strong>. Selamat membaca tanpa iklan!</div>
    <a class="btn btn-warning" href="{{ route('comics.index') }}">Mulai membaca</a>
  @elseif(in_array($trx->status, ['expire','failed']))
    <div class="alert alert-danger">Tagihan {{ $trx->status === 'expire' ? 'kedaluwarsa' : 'gagal' }}.</div>
    <a class="btn btn-warning" href="{{ route('plans.index') }}">Pilih paket lagi</a>
  @else
    @if($trx->payment_method === 'va')
      <p class="mb-1">Transfer ke Virtual Account <strong>{{ $trx->bank_code }}</strong></p>
      <div class="fs-2 font-monospace user-select-all">{{ $trx->va_number }}</div>
    @else
      <p class="mb-2">Pindai kode QRIS dengan aplikasi bank atau dompet digital</p>
      <div id="qr" class="d-inline-block bg-white p-3 rounded"></div>
    @endif
    <p class="mt-3 mb-1">Bayar sebelum <strong>{{ $trx->expired_at->format('d M Y H:i') }}</strong></p>
    <p class="text-secondary small" id="st">Menunggu pembayaran… (status diperbarui otomatis)</p>
    @if(config('komikkita.driver') === 'fake')
      <form method="post" action="{{ route('checkout.simulate', $trx->order_id) }}">@csrf
        <button class="btn btn-outline-info">Simulasikan pembayaran (mode demo)</button></form>
    @endif
  @endif
</div></div>
</div></div>

@if($trx->status === 'pending')
@push('scripts')
@if($trx->payment_method === 'qris')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById('qr'), {text: @json($trx->qr_string), width: 220, height: 220});</script>
@endif
<script>
const t = setInterval(async () => {
  const r = await fetch(@json(route('checkout.status', $trx->order_id)), {headers: {Accept: 'application/json'}});
  if ((await r.json()).status !== 'pending') { clearInterval(t); location.reload(); }
}, 4000);
</script>
@endpush
@endif
@endsection
