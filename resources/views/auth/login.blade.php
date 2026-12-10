@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
  <h3 class="mb-3">Masuk</h3>
  <form method="post" action="{{ route('login') }}" class="vstack gap-3">@csrf
    <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
    <input class="form-control" type="password" name="password" placeholder="Kata sandi" required>
    <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="rm"><label class="form-check-label" for="rm">Ingat saya</label></div>
    <button class="btn btn-warning">Masuk</button>
    <a href="{{ route('register') }}">Belum punya akun? Daftar</a>
  </form>
</div></div>
@endsection
