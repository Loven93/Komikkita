<?php

namespace Tests\Unit;

use App\Services\SubscriptionPeriod;
use App\Services\WebhookProcessor;
use PHPUnit\Framework\TestCase;
use DateTimeImmutable;

class SubscriptionPeriodTest extends TestCase
{
    public function test_baru_dihitung_dari_waktu_bayar(): void
    {
        $paid = new DateTimeImmutable('2026-12-10 10:00:00');
        [$s, $e] = SubscriptionPeriod::compute(null, $paid, 7);
        $this->assertSame('2026-12-17 10:00:00', $e->format('Y-m-d H:i:s'));
        $this->assertEquals($paid, $s);
    }

    public function test_perpanjangan_dihitung_dari_end_date_aktif(): void
    {
        $paid = new DateTimeImmutable('2026-12-10 10:00:00');
        [$s, $e] = SubscriptionPeriod::compute(new DateTimeImmutable('2026-12-12 00:00:00'), $paid, 30);
        $this->assertSame('2027-01-11 00:00:00', $e->format('Y-m-d H:i:s'));
    }

    public function test_end_date_lampau_dianggap_tidak_aktif(): void
    {
        $paid = new DateTimeImmutable('2026-12-10 10:00:00');
        [, $e] = SubscriptionPeriod::compute(new DateTimeImmutable('2026-12-01 00:00:00'), $paid, 1);
        $this->assertSame('2026-12-11 10:00:00', $e->format('Y-m-d H:i:s'));
    }

    public function test_parsing_payload_webhook(): void
    {
        $va = ['payment_id' => 'p1', 'external_id' => 'KK-1', 'amount' => 8000];
        $qr = ['event' => 'qr.payment', 'data' => ['reference_id' => 'KK-2', 'amount' => 1200, 'status' => 'SUCCEEDED']];
        $this->assertSame('KK-1', WebhookProcessor::orderIdFrom($va));
        $this->assertTrue(WebhookProcessor::isPaidEvent($va));
        $this->assertSame('KK-2', WebhookProcessor::orderIdFrom($qr));
        $this->assertTrue(WebhookProcessor::isPaidEvent($qr));
        $this->assertSame(1200, WebhookProcessor::amountFrom($qr));
        $this->assertFalse(WebhookProcessor::isPaidEvent(['event' => 'qr.payment', 'data' => ['status' => 'FAILED']]));
        $this->assertFalse(WebhookProcessor::isPaidEvent(['external_id' => 'KK-3', 'status' => 'PENDING']));
    }
}
