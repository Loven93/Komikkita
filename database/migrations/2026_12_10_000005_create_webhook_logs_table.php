<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('webhook_logs', function (Blueprint $t) {
            $t->id();
            $t->string('order_id', 100)->nullable()->index();
            $t->string('webhook_id', 100)->nullable()->unique();
            $t->jsonb('payload');
            $t->boolean('token_valid');
            $t->timestamp('received_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
    }
};
