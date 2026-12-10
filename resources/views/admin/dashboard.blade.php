@extends('layouts.app')
@section('title', 'Dasbor Admin')
@section('content')
<h3>Dasbor Administrator</h3>
<div class="mb-3 d-flex gap-2">
  <a class="btn btn-outline-light" href="{{ route('admin.comics.index') }}">Kelola Komik</a>
  <a class="btn btn-outline-light" href="{{ route('admin.plans.index') }}">Kelola Paket</a>
  <a class="btn btn-outline-light" href="{{ route('admin.transactions.index') }}">Transaksi</a>
</div>
<div class="row g-3">
  @foreach([['Komik',$comics],['Pengguna',$users],['Pengguna Pro',$pro],['Pendapatan (settlement)','Rp '.number_format($revenue,0,',','.')]] as [$l,$v])
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-secondary small">{{ $l }}</div><div class="fs-3">{{ $v }}</div></div></div></div>
  @endforeach
</div>
<h5 class="mt-4">Transaksi menurut status</h5>
<div class="d-flex gap-2">@foreach(['pending','settlement','expire','failed'] as $s)
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.transactions.index', ['status'=>$s]) }}">{{ $s }}: {{ $byStatus[$s] ?? 0 }}</a>@endforeach</div>
@endsection
