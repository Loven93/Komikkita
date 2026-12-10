<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComicView extends Model
{
    public $timestamps = false; // hanya viewed_at
    protected $guarded = [];

    protected function casts(): array
    {
        return ['viewed_at' => 'datetime'];
    }
}
