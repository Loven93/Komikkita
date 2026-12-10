<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comic extends Model
{
    protected $guarded = [];

    public function views(): HasMany { return $this->hasMany(ComicView::class); }

    public function chapters(): HasMany { return $this->hasMany(Chapter::class)->orderByDesc('number'); }

    public function coverUrl(): string
    {
        $p = $this->cover_path;
        if (! $p) return 'https://placehold.co/300x420/222/aaa?text=' . urlencode($this->title);
        return str_starts_with($p, 'http') ? $p : asset('storage/' . $p);
    }
}
