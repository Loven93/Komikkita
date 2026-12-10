@extends('layouts.app')
@section('title', 'Kelola Paket')
@section('content')
<h3>Kelola Paket</h3>
@foreach($plans as $p)
<form method="post" action="{{ route('admin.plans.update', $p) }}" class="row g-2 align-items-center mb-2">@csrf @method('PUT')
  <div class="col-md-3"><input class="form-control" name="name" value="{{ $p->name }}"></div>
  <div class="col-md-2"><input class="form-control" type="number" name="duration_days" value="{{ $p->duration_days }}"></div>
  <div class="col-md-3"><input class="form-control" type="number" name="price" value="{{ $p->price }}"></div>
  <div class="col-md-2"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($p->is_active)><label class="form-check-label">Aktif</label></div></div>
  <div class="col-md-2"><button class="btn btn-warning btn-sm">Simpan</button></div>
</form>
@endforeach
<p class="text-secondary small mt-2">Kolom: nama, durasi (hari), harga (rupiah), status aktif.</p>
@endsection
