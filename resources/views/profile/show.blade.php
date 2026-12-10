@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<h3>Profil</h3>
<div class="card mb-4"><div class="card-body">
  <div><strong>{{ $user->name }}</strong> <span class="text-secondary">{{ $user->email }}</span></div>
  <div class="mt-2">Status: <span class="badge {{ $isPro ? 'text-bg-warning' : 'text-bg-secondary' }}">{{ $isPro ? 'PRO' : 'FREE' }}</span></div>
  @if($sub)<div class="mt-1">Paket {{ $sub->plan->name }} berlaku sampai <strong>{{ $sub->end_date->format('d M Y H:i') }}</strong></div>
  @else<div class="mt-1 text-secondary">Belum ada langganan aktif. <a href="{{ route('plans.index') }}">Lihat paket</a></div>@endif
</div></div>
<h5>Riwayat Transaksi</h5>
<div class="table-responsive"><table class="table table-sm align-middle">
  <thead><tr><th>Order</th><th>Paket</th><th>Metode</th><th class="text-end">Nominal</th><th>Status</th><th>Waktu</th></tr></thead>
  <tbody>@forelse($transactions as $t)
    <tr><td>@if($t->status==='pending')<a href="{{ route('checkout.show',$t->order_id) }}">{{ $t->order_id }}</a>@else{{ $t->order_id }}@endif</td>
      <td>{{ $t->plan->name }}</td><td>{{ strtoupper($t->payment_method) }} {{ $t->bank_code }}</td>
      <td class="text-end">Rp {{ number_format($t->gross_amount,0,',','.') }}</td><td>{{ $t->status }}</td><td>{{ $t->created_at->format('d M Y H:i') }}</td></tr>
  @empty <tr><td colspan="6" class="text-secondary">Belum ada transaksi.</td></tr> @endforelse</tbody></table></div>
@endsection
