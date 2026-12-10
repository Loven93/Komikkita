<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('plan_id')->constrained();
            // unik: satu transaksi menghasilkan paling banyak satu langganan (aturan bisnis 4)
            $t->foreignId('transaction_id')->unique()->constrained();
            $t->timestamp('start_date');
            $t->timestamp('end_date');
            $t->string('status', 10)->default('active');
            $t->timestamps();
        });
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('active','expired'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
