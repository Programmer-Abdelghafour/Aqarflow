<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('pricing', [
            'plans' => Plan::query()->orderBy('sort_order')->get(),
            'currentSubscription' => $request->user()?->activeSubscription(),
        ]);
    }
}
