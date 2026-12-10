<?php

namespace App\Http\Controllers;

use App\Models\WebhookLog;
use App\Services\WebhookProcessor;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    /** KF-06: verifikasi x-callback-token, catat log, lalu proses secara idempoten. */
    public function __invoke(Request $request, WebhookProcessor $processor): JsonResponse
    {
        $expected = (string) config('komikkita.xendit.callback_token');
        $given = (string) $request->header('x-callback-token');
        $valid = $expected !== '' && hash_equals($expected, $given);

        $payload = $request->all();
        $webhookId = $valid ? $request->header('webhook-id') : null; // jangan simpan ID dari kiriman tak sah

        if ($webhookId && WebhookLog::where('webhook_id', $webhookId)->exists()) {
            return response()->json(['status' => 'duplicate']);
        }

        try {
            WebhookLog::create([
                'order_id'    => WebhookProcessor::orderIdFrom($payload),
                'webhook_id'  => $webhookId,
                'payload'     => $payload,
                'token_valid' => $valid,
                'received_at' => now(),
            ]);
        } catch (QueryException $e) {
            return response()->json(['status' => 'duplicate']); // balapan pada kolom unik webhook_id
        }

        if (! $valid) {
            return response()->json(['status' => 'unauthorized'], 401);
        }

        return response()->json(['status' => $processor->process($payload)]);
    }
}
