@extends('layouts.app')
@section('title', 'Kelola Komik')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Kelola Komik</h3><a class="btn btn-warning" href="{{ route('admin.comics.create') }}">+ Komik</a></div>
<table class="table align-middle"><thead><tr><th>Judul</th><th>Tipe</th><th>Status</th><th>Chapter</th><th></th></tr></thead><tbody>
@foreach($comics as $c)
<tr><td>{{ $c->title }}</td><td>{{ $c->type }}</td><td>{{ $c->status }}</td><td>{{ $c->chapters_count }}</td>
<td class="text-end"><a class="btn btn-sm btn-outline-light" href="{{ route('admin.comics.edit', $c) }}">Ubah / Chapter</a>
<form class="d-inline" method="post" action="{{ route('admin.comics.destroy', $c) }}" onsubmit="return confirm('Hapus komik ini beserta chapter-nya?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
@endforeach</tbody></table>{{ $comics->links() }}
@endsection
