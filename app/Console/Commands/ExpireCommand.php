<?php

namespace App\Console\Commands;

use App\Services\SubscriptionService;
use Illuminate\Console\Command;

class ExpireCommand extends Command
{
    protected $signature = 'komikkita:expire';
    protected $description = 'Kedaluwarsakan langganan, turunkan role Pro, dan tandai transaksi pending yang lewat batas waktu';

    public function handle(SubscriptionService $svc): int
    {
        $r = $svc->expireDue();
        $this->info("Langganan expired: {$r['subs']}, user turun ke Free: {$r['users']}, transaksi expire: {$r['trx']}");

        return self::SUCCESS;
    }
}
