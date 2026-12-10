@extends('layouts.app')
@section('title', 'Transaksi')
@section('content')
<h3>Daftar Transaksi</h3>
<div class="mb-3 d-flex gap-2"><a class="btn btn-sm btn-outline-light" href="{{ route('admin.transactions.index') }}">Semua</a>
@foreach(['pending','settlement','expire','failed'] as $s)<a class="btn btn-sm {{ request('status')===$s?'btn-warning':'btn-outline-light' }}" href="{{ route('admin.transactions.index',['status'=>$s]) }}">{{ $s }}</a>@endforeach</div>
<div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Order</th><th>Pengguna</th><th>Paket</th><th>Metode</th><th class="text-end">Nominal</th><th>Status</th><th>Dibayar</th><th>Dibuat</th></tr></thead><tbody>
@forelse($transactions as $t)
<tr><td class="font-monospace small">{{ $t->order_id }}</td><td>{{ $t->user->name }}</td><td>{{ $t->plan->name }}</td><td>{{ strtoupper($t->payment_method) }} {{ $t->bank_code }}</td>
<td class="text-end">Rp {{ number_format($t->gross_amount,0,',','.') }}</td>
<td><span class="badge text-bg-{{ ['pending'=>'secondary','settlement'=>'success','expire'=>'dark','failed'=>'danger'][$t->status] }}">{{ $t->status }}</span></td>
<td>{{ $t->paid_at?->format('d M H:i') ?? '—' }}</td><td>{{ $t->created_at->format('d M H:i') }}</td></tr>
@empty <tr><td colspan="8" class="text-secondary">Tidak ada transaksi.</td></tr> @endforelse</tbody></table></div>
{{ $transactions->links() }}
@endsection
