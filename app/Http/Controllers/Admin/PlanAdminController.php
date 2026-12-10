<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanAdminController extends Controller
{
    public function index() { return view('admin.plans.index', ['plans' => Plan::orderBy('duration_days')->get()]); }

    public function update(Request $r, Plan $plan)
    {
        $d = $r->validate([
            'name' => ['required', 'string', 'max:100'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'integer', 'min:1000'],
        ]);
        $plan->update($d + ['is_active' => $r->boolean('is_active')]);

        return back()->with('ok', "Paket {$plan->name} diperbarui.");
    }
}
