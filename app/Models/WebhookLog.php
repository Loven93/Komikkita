<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    // Tabel hanya punya received_at, bukan created_at/updated_at
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return ['payload' => 'array', 'token_valid' => 'boolean', 'received_at' => 'datetime'];
    }
}
