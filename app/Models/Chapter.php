<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function comic(): BelongsTo { return $this->belongsTo(Comic::class); }
    public function pages(): HasMany { return $this->hasMany(ChapterPage::class)->orderBy('page_number'); }

    public function label(): string
    {
        return rtrim(rtrim(number_format((float) $this->number, 1, '.', ''), '0'), '.');
    }
}
