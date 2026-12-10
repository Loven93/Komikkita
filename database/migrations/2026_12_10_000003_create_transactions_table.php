<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->string('order_id', 100)->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('plan_id')->constrained();
            $t->string('payment_method', 10);
            $t->string('bank_code', 20)->nullable();
            $t->string('xendit_id', 100)->nullable();
            $t->string('va_number', 50)->nullable();
            $t->text('qr_string')->nullable();
            $t->unsignedBigInteger('gross_amount');
            $t->string('status', 20)->default('pending');
            $t->timestamp('expired_at');
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
            $t->index('status');
        });
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE transactions ADD CONSTRAINT transactions_status_check CHECK (status IN ('pending','settlement','expire','failed'))");
            DB::statement("ALTER TABLE transactions ADD CONSTRAINT transactions_method_check CHECK (payment_method IN ('va','qris'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
