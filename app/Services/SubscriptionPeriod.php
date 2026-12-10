<?php

namespace App\Services;

use DateInterval;
use DateTimeImmutable;

/**
 * Perhitungan masa berlaku murni (tanpa database) agar mudah diuji.
 * Aturan bisnis 2: bila masih Pro, masa berlaku baru dihitung dari end_date aktif (perpanjangan);
 * bila tidak, dihitung dari waktu pembayaran berhasil.
 */
class SubscriptionPeriod
{
    /** @return array{0: DateTimeImmutable, 1: DateTimeImmutable} [start, end] */
    public static function compute(?DateTimeImmutable $activeEnd, DateTimeImmutable $paidAt, int $durationDays): array
    {
        $start = ($activeEnd !== null && $activeEnd > $paidAt) ? $activeEnd : $paidAt;
        $end = $start->add(new DateInterval('P' . $durationDays . 'D'));

        return [$start, $end];
    }
}
