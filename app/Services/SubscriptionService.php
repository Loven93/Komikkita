<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * KF-07: ubah transaksi pending -> settlement, buat langganan, set role Pro.
     * Idempoten: transaksi yang sudah bukan pending diabaikan (return null), sehingga
     * webhook yang dikirim ulang tidak memperpanjang masa berlaku dua kali.
     */
    public function activate(int $transactionId): ?Subscription
    {
        return DB::transaction(function () use ($transactionId) {
            $trx = Transaction::whereKey($transactionId)->lockForUpdate()->first();
            if (! $trx || $trx->status !== 'pending') {
                return null;
            }

            $user = User::whereKey($trx->user_id)->lockForUpdate()->first();
            $now = new DateTimeImmutable();

            $activeEnd = Subscription::where('user_id', $user->id)
                ->where('status', 'active')->where('end_date', '>', now())->max('end_date');

            [$start, $end] = SubscriptionPeriod::compute(
                $activeEnd ? new DateTimeImmutable($activeEnd) : null,
                $now,
                (int) $trx->plan->duration_days,
            );

            $trx->update(['status' => 'settlement', 'paid_at' => now()]);

            $sub = Subscription::create([
                'user_id'        => $user->id,
                'plan_id'        => $trx->plan_id,
                'transaction_id' => $trx->id,
                'start_date'     => $start,
                'end_date'       => $end,
                'status'         => 'active',
            ]);

            $user->forceFill(['role' => 'pro'])->save();

            return $sub;
        });
    }

    /** Pro hanya bila role Pro DAN masih ada langganan aktif; benefit berhenti tepat di end_date. */
    public function isProNow(?User $user): bool
    {
        if (! $user || $user->role !== 'pro') {
            return false;
        }

        return Subscription::where('user_id', $user->id)->where('status', 'active')
            ->where('end_date', '>', now())->exists();
    }

    public function activeSubscription(User $user): ?Subscription
    {
        return Subscription::with('plan')->where('user_id', $user->id)->where('status', 'active')
            ->where('end_date', '>', now())->orderByDesc('end_date')->first();
    }

    /** KF-09: dijalankan scheduler. @return array{subs:int, users:int, trx:int} */
    public function expireDue(): array
    {
        $subs = Subscription::where('status', 'active')->where('end_date', '<=', now())->update(['status' => 'expired']);

        $users = User::where('role', 'pro')->whereNotExists(function ($q) {
            $q->select(DB::raw(1))->from('subscriptions')
                ->whereColumn('subscriptions.user_id', 'users.id')
                ->where('subscriptions.status', 'active')->where('subscriptions.end_date', '>', now());
        })->update(['role' => 'free']);

        $trx = Transaction::where('status', 'pending')->where('expired_at', '<=', now())->update(['status' => 'expire']);

        return ['subs' => $subs, 'users' => $users, 'trx' => $trx];
    }
}
