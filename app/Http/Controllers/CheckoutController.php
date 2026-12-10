<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Transaction;
use App\Services\PaymentService;
use App\Services\SubscriptionService;
use App\Services\WebhookProcessor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    /** KF-04 + KF-05 */
    public function store(Request $r, PaymentService $payments)
    {
        $data = $r->validate([
            'plan_id'        => ['required', Rule::exists('plans', 'id')->where('is_active', true)],
            'payment_method' => ['required', 'in:va,qris'],
            'bank_code'      => ['required_if:payment_method,va', 'nullable', Rule::in(config('komikkita.banks'))],
        ], [
            'payment_method.required' => 'Pilih metode pembayaran (VA atau QRIS) terlebih dahulu.',
            'bank_code.required_if'   => 'Pilih bank untuk Virtual Account.',
        ]);

        try {
            $trx = $payments->checkout($r->user(), Plan::findOrFail($data['plan_id']), $data['payment_method'], $data['bank_code'] ?? null);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['payment_method' => 'Gagal membuat tagihan. Coba lagi sebentar.']);
        }

        return redirect()->route('checkout.show', $trx->order_id);
    }

    public function show(Request $r, string $order)
    {
        return view('checkout.show', ['trx' => $this->own($r, $order)->load('plan')]);
    }

    /** Dipolling halaman instruksi untuk mendeteksi pembayaran berhasil */
    public function status(Request $r, string $order)
    {
        $trx = $this->own($r, $order);

        return response()->json(['status' => $trx->status]);
    }

    /** Hanya mode fake: meniru Xendit yang mengirim notifikasi "dibayar". */
    public function simulatePay(Request $r, string $order, WebhookProcessor $processor)
    {
        abort_unless(config('komikkita.driver') === 'fake', 404);
        $trx = $this->own($r, $order);

        $payload = $trx->payment_method === 'va'
            ? ['id' => 'sim', 'payment_id' => 'sim-' . $trx->id, 'external_id' => $trx->order_id, 'amount' => $trx->gross_amount]
            : ['event' => 'qr.payment', 'data' => ['reference_id' => $trx->order_id, 'amount' => $trx->gross_amount, 'status' => 'SUCCEEDED']];

        $processor->process($payload);

        return redirect()->route('checkout.show', $order);
    }

    private function own(Request $r, string $order): Transaction
    {
        return Transaction::where('order_id', $order)->where('user_id', $r->user()->id)->firstOrFail();
    }
}
