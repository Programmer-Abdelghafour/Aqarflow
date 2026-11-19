<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PropertyStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Inquiry;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::query()->count(),
            'agencies' => Agency::query()->count(),
            'properties' => Property::query()->count(),
            'inquiries' => Inquiry::query()->count(),
            'revenue' => (float) Payment::query()->where('status', 'paid')->sum('amount'),
            'active_subscriptions' => Subscription::query()
                ->where('status', 'active')
                ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
                ->count(),
        ];

        $usersByRole = collect(UserRole::cases())->mapWithKeys(fn (UserRole $role) => [
            $role->value => User::query()->where('role', $role->value)->count(),
        ]);

        $propertyStatuses = collect(PropertyStatus::cases())->mapWithKeys(fn (PropertyStatus $status) => [
            $status->value => Property::query()->where('status', $status->value)->count(),
        ]);

        $revenueTrend = [];

        for ($i = 5; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = $start->copy()->endOfMonth();

            $revenueTrend[] = [
                'label' => $start->translatedFormat('M'),
                'value' => (float) Payment::query()
                    ->where('status', 'paid')
                    ->whereBetween('paid_at', [$start, $end])
                    ->sum('amount'),
            ];
        }

        $signupTrend = [];

        for ($i = 5; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = $start->copy()->endOfMonth();

            $signupTrend[] = [
                'label' => $start->translatedFormat('M'),
                'value' => User::query()->whereBetween('created_at', [$start, $end])->count(),
            ];
        }

        $recentUsers = User::query()->latest()->take(5)->get();

        $recentProperties = Property::query()->with(['city', 'user'])->latest()->take(5)->get();

        $topAgencies = Agency::query()
            ->withCount('properties')
            ->orderByDesc('properties_count')
            ->take(4)
            ->get();

        $revenueThisMonth = (float) Payment::query()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('amount');

        return view('admin.index', compact(
            'stats',
            'usersByRole',
            'propertyStatuses',
            'revenueTrend',
            'signupTrend',
            'recentUsers',
            'recentProperties',
            'topAgencies',
            'revenueThisMonth',
        ));
    }
}
