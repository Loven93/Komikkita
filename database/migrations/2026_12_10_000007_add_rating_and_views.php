<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('comics', function (Blueprint $t) {
            $t->decimal('rating', 3, 1)->nullable(); // 0.0 - 10.0, diisi admin
        });
        // Satu baris per pembukaan chapter; dipakai untuk Rank Harian/Mingguan/All Time
        Schema::create('comic_views', function (Blueprint $t) {
            $t->id();
            $t->foreignId('comic_id')->constrained()->cascadeOnDelete();
            $t->timestamp('viewed_at')->useCurrent();
            $t->index(['comic_id', 'viewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_views');
        Schema::table('comics', fn (Blueprint $t) => $t->dropColumn('rating'));
    }
};
