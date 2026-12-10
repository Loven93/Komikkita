<?php

namespace App\Http\Controllers;

use App\Models\Plan;

class PlanController extends Controller
{
    /** KF-03 */
    public function index()
    {
        return view('plans.index', ['plans' => Plan::where('is_active', true)->orderBy('duration_days')->get()]);
    }
}
