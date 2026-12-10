@extends('layouts.app')
@section('title', $comic->exists ? 'Ubah Komik' : 'Tambah Komik')
@section('content')
<h3>{{ $comic->exists ? 'Ubah Komik' : 'Tambah Komik' }}</h3>
<form method="post" enctype="multipart/form-data" class="vstack gap-3 mb-5" style="max-width:640px"
      action="{{ $comic->exists ? route('admin.comics.update', $comic) : route('admin.comics.store') }}">
  @csrf @if($comic->exists) @method('PUT') @endif
  <input class="form-control" name="title" placeholder="Judul" value="{{ old('title', $comic->title) }}" required>
  <div class="row g-2">
    <div class="col"><select class="form-select" name="type">@foreach(['manga','manhwa','manhua'] as $t)<option @selected(old('type',$comic->type)===$t)>{{ $t }}</option>@endforeach</select></div>
    <div class="col"><select class="form-select" name="status">@foreach(['ongoing','completed'] as $t)<option @selected(old('status',$comic->status)===$t)>{{ $t }}</option>@endforeach</select></div>
  </div>
  <input class="form-control" type="number" step="0.1" min="0" max="10" name="rating" placeholder="Rating 0-10 (boleh kosong)" value="{{ old('rating', $comic->rating) }}">
  <textarea class="form-control" name="synopsis" rows="4" placeholder="Sinopsis (boleh kosong)">{{ old('synopsis', $comic->synopsis) }}</textarea>
  <div><label class="form-label">Sampul (boleh kosong)</label><input class="form-control" type="file" name="cover" accept="image/*"></div>
  <button class="btn btn-warning">Simpan</button>
</form>

@if($comic->exists)
<h5>Chapter</h5>
<ul class="list-group mb-4" style="max-width:640px">
@foreach($comic->chapters as $ch)
  <li class="list-group-item d-flex justify-content-between align-items-center">Chapter {{ $ch->label() }} {{ $ch->title ? '— '.$ch->title : '' }}
    <form method="post" action="{{ route('admin.chapters.destroy', $ch) }}" onsubmit="return confirm('Hapus chapter?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></li>
@endforeach</ul>
<h6>Tambah chapter</h6>
<form method="post" enctype="multipart/form-data" class="vstack gap-2" style="max-width:640px" action="{{ route('admin.chapters.store', $comic) }}">@csrf
  <div class="row g-2"><div class="col-4"><input class="form-control" name="number" placeholder="Nomor (mis. 7.1)" required></div>
  <div class="col"><input class="form-control" name="title" placeholder="Judul (boleh kosong)"></div></div>
  <input class="form-control" type="file" name="images[]" accept="image/*" multiple required>
  <button class="btn btn-outline-warning">Unggah chapter</button>
</form>
@endif
@endsection
