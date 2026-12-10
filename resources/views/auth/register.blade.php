@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
  <h3 class="mb-3">Daftar</h3>
  <form method="post" action="{{ route('register') }}" class="vstack gap-3">@csrf
    <input class="form-control" name="name" value="{{ old('name') }}" placeholder="Nama" required>
    <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input class="form-control" type="password" name="password" placeholder="Kata sandi (min. 8 karakter)" required>
    <input class="form-control" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
    <button class="btn btn-warning">Buat akun</button>
  </form>
</div></div>
@endsection
