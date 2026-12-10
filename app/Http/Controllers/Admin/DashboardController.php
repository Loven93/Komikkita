<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'comics' => Comic::count(),
            'users' => User::where('is_admin', false)->count(),
            'pro' => User::where('role', 'pro')->count(),
            'byStatus' => Transaction::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'revenue' => Transaction::where('status', 'settlement')->sum('gross_amount'),
        ]);
    }
}
