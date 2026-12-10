<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('comics', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('type', 10);
            $t->string('status', 10)->default('ongoing');
            $t->text('synopsis')->nullable();
            $t->string('cover_path')->nullable();
            $t->timestamps();
        });
        Schema::create('chapters', function (Blueprint $t) {
            $t->id();
            $t->foreignId('comic_id')->constrained()->cascadeOnDelete();
            $t->decimal('number', 6, 1);
            $t->string('title')->nullable();
            $t->timestamp('published_at')->useCurrent();
            $t->timestamps();
            $t->unique(['comic_id', 'number']);
        });
        Schema::create('chapter_pages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('chapter_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('page_number');
            $t->string('image_path');
            $t->timestamps();
        });
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE comics ADD CONSTRAINT comics_type_check CHECK (type IN ('manga','manhwa','manhua'))");
            DB::statement("ALTER TABLE comics ADD CONSTRAINT comics_status_check CHECK (status IN ('ongoing','completed'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('chapter_pages');
        Schema::dropIfExists('chapters');
        Schema::dropIfExists('comics');
    }
};
