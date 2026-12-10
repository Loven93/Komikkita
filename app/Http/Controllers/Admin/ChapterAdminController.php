<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChapterAdminController extends Controller
{
    public function store(Request $r, Comic $comic)
    {
        $d = $r->validate([
            'number' => ['required', 'numeric', 'min:0', Rule::unique('chapters')->where('comic_id', $comic->id)],
            'title' => ['nullable', 'string', 'max:255'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:4096'],
        ]);

        $chapter = $comic->chapters()->create(['number' => $d['number'], 'title' => $d['title'] ?? null]);
        foreach ($r->file('images') as $i => $file) {
            $chapter->pages()->create(['page_number' => $i + 1, 'image_path' => $file->store("pages/{$chapter->id}", 'public')]);
        }

        return back()->with('ok', 'Chapter ditambahkan.');
    }

    public function destroy(Chapter $chapter)
    {
        $chapter->delete();

        return back()->with('ok', 'Chapter dihapus.');
    }
}
