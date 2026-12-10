<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionAdminController extends Controller
{
    public function index(Request $r)
    {
        $trx = Transaction::with(['user', 'plan'])
            ->when($r->filled('status'), fn ($q) => $q->where('status', $r->status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.transactions.index', ['transactions' => $trx]);
    }
}
