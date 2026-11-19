<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $subscriptions = Subscription::query()
            ->with(['user', 'plan'])
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'active' => Subscription::query()->where('status', 'active')->count(),
            'expired' => Subscription::query()->where('status', 'expired')->count(),
            'canceled' => Subscription::query()->where('status', 'canceled')->count(),
            'revenue' => (float) Payment::query()->where('status', 'paid')->sum('amount'),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'stats'));
    }
}
