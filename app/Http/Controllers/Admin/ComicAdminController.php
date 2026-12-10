<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ComicAdminController extends Controller
{
    public function index() { return view('admin.comics.index', ['comics' => Comic::withCount('chapters')->latest()->paginate(15)]); }
    public function create() { return view('admin.comics.form', ['comic' => new Comic()]); }
    public function edit(Comic $comic) { return view('admin.comics.form', ['comic' => $comic->load('chapters')]); }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:manga,manhwa,manhua'],
            'status' => ['required', 'in:ongoing,completed'],
            'synopsis' => ['nullable', 'string'],
            'rating' => ['nullable', 'numeric', 'between:0,10'],
            'cover' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules());
        $comic = Comic::create([
            'title' => $d['title'], 'type' => $d['type'], 'status' => $d['status'], 'synopsis' => $d['synopsis'] ?? null, 'rating' => $d['rating'] ?? null,
            'slug' => $this->uniqueSlug($d['title']),
            'cover_path' => $r->hasFile('cover') ? $r->file('cover')->store('covers', 'public') : null,
        ]);

        return redirect()->route('admin.comics.edit', $comic)->with('ok', 'Komik ditambahkan. Silakan tambah chapter.');
    }

    public function update(Request $r, Comic $comic)
    {
        $d = $r->validate($this->rules());
        $comic->fill(['title' => $d['title'], 'type' => $d['type'], 'status' => $d['status'], 'synopsis' => $d['synopsis'] ?? null, 'rating' => $d['rating'] ?? null]);
        if ($r->hasFile('cover')) {
            if ($comic->cover_path && ! str_starts_with($comic->cover_path, 'http')) Storage::disk('public')->delete($comic->cover_path);
            $comic->cover_path = $r->file('cover')->store('covers', 'public');
        }
        $comic->save();

        return back()->with('ok', 'Komik diperbarui.');
    }

    public function destroy(Comic $comic)
    {
        $comic->delete();

        return redirect()->route('admin.comics.index')->with('ok', 'Komik dihapus.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'komik';
        $slug = $base;
        for ($i = 2; Comic::where('slug', $slug)->exists(); $i++) $slug = "$base-$i";

        return $slug;
    }
}
