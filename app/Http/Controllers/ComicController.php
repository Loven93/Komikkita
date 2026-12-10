<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Comic;
use App\Models\ComicView;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class ComicController extends Controller
{
    /** KF-01: katalog, pencarian, filter tipe, dan tab Rekomendasi / Rank */
    public function index(Request $r)
    {
        $tab = in_array($r->tab, ['harian', 'mingguan', 'all']) ? $r->tab : 'rekomendasi';
        $since = ['harian' => now()->subDay(), 'mingguan' => now()->subWeek()][$tab] ?? null;

        $newChapters = fn ($q) => $q->where('published_at', '>=', now()->subDays(3));

        $query = Comic::query()
            ->withCount(['chapters as new_chapters_count' => $newChapters])
            ->when($r->filled('q'), fn ($q) => $q->where('title', 'ilike', '%' . $r->q . '%'))
            ->when($r->filled('type'), fn ($q) => $q->where('type', $r->type));

        if ($tab === 'rekomendasi') {
            $query->orderByRaw('rating desc nulls last')->latest();
        } else {
            $query->withCount(['views as views_count' => fn ($q) => $since ? $q->where('viewed_at', '>=', $since) : $q])
                ->orderByDesc('views_count')->latest();
        }

        $comics = $query->paginate(18)->withQueryString();

        $featured = ($r->filled('q') || $r->filled('type') || $comics->currentPage() > 1) ? collect()
            : Comic::withCount(['chapters as new_chapters_count' => $newChapters])
                ->orderByRaw('rating desc nulls last')->latest()->take(9)->get();

        // Dua bagian tambahan pada tab Rekomendasi (hanya tanpa pencarian/filter, halaman 1)
        $latest = $fresh = collect();
        if ($tab === 'rekomendasi' && $featured->isNotEmpty()) {
            $latest = Comic::with('chapters')->withCount(['chapters as new_chapters_count' => $newChapters])
                ->withMax('chapters as last_at', 'published_at')->has('chapters')
                ->orderByDesc('last_at')->take(10)->get();
            $fresh = Comic::with('chapters')->withCount(['chapters as new_chapters_count' => $newChapters])
                ->where('created_at', '>=', now()->subDays(14))->latest()->take(5)->get();
        }

        return view('comics.index', compact('comics', 'featured', 'tab', 'latest', 'fresh'));
    }

    public function show(Comic $comic)
    {
        return view('comics.show', ['comic' => $comic->load('chapters')]);
    }

    /** KF-01 + KF-02: halaman baca; iklan hanya untuk non-Pro */
    public function read(Chapter $chapter, SubscriptionService $subs)
    {
        $chapter->load('comic', 'pages');
        ComicView::create(['comic_id' => $chapter->comic_id, 'viewed_at' => now()]);

        $prev = Chapter::where('comic_id', $chapter->comic_id)->where('number', '<', $chapter->number)->orderByDesc('number')->first();
        $next = Chapter::where('comic_id', $chapter->comic_id)->where('number', '>', $chapter->number)->orderBy('number')->first();

        return view('comics.read', [
            'chapter' => $chapter, 'prev' => $prev, 'next' => $next,
            'showAds' => ! $subs->isProNow(auth()->user()),
        ]);
    }
}
