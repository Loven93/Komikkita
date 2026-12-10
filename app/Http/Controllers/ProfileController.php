<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /** KF-08 */
    public function show(Request $r, SubscriptionService $subs)
    {
        return view('profile.show', [
            'user' => $r->user(),
            'isPro' => $subs->isProNow($r->user()),
            'sub' => $subs->activeSubscription($r->user()),
            'transactions' => Transaction::with('plan')->where('user_id', $r->user()->id)->latest()->get(),
        ]);
    }
}
