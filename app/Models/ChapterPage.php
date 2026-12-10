<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChapterPage extends Model
{
    protected $guarded = [];

    public function url(): string
    {
        $p = $this->image_path;
        return str_starts_with($p, 'http') ? $p : asset('storage/' . $p);
    }
}
