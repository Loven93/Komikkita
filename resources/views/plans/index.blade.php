@extends('layouts.app')
@section('title', 'Paket Pro')
@section('content')
<h3 class="mb-1">Paket Pro</h3>
<p class="text-secondary">Baca tanpa iklan. Bayar lewat Virtual Account atau QRIS, aktif otomatis.</p>
<div class="row row-cols-1 row-cols-md-4 g-3">
@foreach($plans as $p)
  <div class="col"><div class="card h-100 text-center border-warning-subtle"><div class="card-body d-flex flex-column">
    <h5>{{ $p->name }}</h5>
    <div class="display-6 text-warning">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
    <p class="text-secondary">{{ $p->duration_days }} hari</p>
    @auth <button class="btn btn-warning mt-auto" data-bs-toggle="modal" data-bs-target="#co" data-plan="{{ $p->id }}" data-name="{{ $p->name }}" data-price="Rp {{ number_format($p->price,0,',','.') }}">Pilih</button>
    @else <a class="btn btn-outline-warning mt-auto" href="{{ route('login') }}">Masuk untuk membeli</a> @endauth
  </div></div></div>
@endforeach
</div>

@auth
<div class="modal fade" id="co" tabindex="-1"><div class="modal-dialog"><form class="modal-content" method="post" action="{{ route('checkout.store') }}">@csrf
  <div class="modal-header"><h5 class="modal-title">Checkout</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body vstack gap-3">
    <input type="hidden" name="plan_id" id="plan_id">
    <div>Paket <strong id="plan_name"></strong> — <strong id="plan_price" class="text-warning"></strong></div>
    <div><label class="form-label">Metode pembayaran</label>
      <select class="form-select" name="payment_method" id="method" required>
        <option value="">— pilih —</option><option value="va">Virtual Account (bank)</option><option value="qris">QRIS</option></select></div>
    <div id="bank_box" class="d-none"><label class="form-label">Bank</label>
      <select class="form-select" name="bank_code">@foreach(config('komikkita.banks') as $b)<option>{{ $b }}</option>@endforeach</select></div>
  </div>
  <div class="modal-footer"><button class="btn btn-warning">Buat tagihan</button></div>
</form></div></div>
@push('scripts')
<script>
document.getElementById('co').addEventListener('show.bs.modal', e => {
  const b = e.relatedTarget;
  plan_id.value = b.dataset.plan; plan_name.textContent = b.dataset.name; plan_price.textContent = b.dataset.price;
});
method.addEventListener('change', () => bank_box.classList.toggle('d-none', method.value !== 'va'));
</script>
@endpush
@endauth
@endsection
