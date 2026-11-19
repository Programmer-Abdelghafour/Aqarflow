<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\InquiryStatus;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Plan;
use App\Models\Property;
use App\Models\PropertyView;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (! $user->canPublish()) {
            return $this->buyerDashboard($request);
        }

        $agency = $user->currentAgency();

        $propertiesQuery = Property::query()->where(function (Builder $query) use ($user, $agency) {
            $query->where('user_id', $user->id);

            if ($agency) {
                $query->orWhere('agency_id', $agency->id);
            }
        });

        $propertyIds = (clone $propertiesQuery)->pluck('id');

        $stats = [
            'properties' => $propertyIds->count(),
            'available' => (clone $propertiesQuery)->where('status', PropertyStatus::Available->value)->count(),
            'views' => (int) (clone $propertiesQuery)->sum('views_count'),
            'inquiries' => Inquiry::query()->whereIn('property_id', $propertyIds)->count(),
            'new_inquiries' => Inquiry::query()->whereIn('property_id', $propertyIds)->where('status', InquiryStatus::New->value)->count(),
        ];

        $viewTrend = [];

        for ($i = 5; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = $start->copy()->endOfMonth();

            $viewTrend[] = [
                'label' => $start->translatedFormat('M'),
                'value' => PropertyView::query()
                    ->whereIn('property_id', $propertyIds)
                    ->whereBetween('viewed_at', [$start, $end])
                    ->count(),
            ];
        }

        $statusBreakdown = collect(PropertyStatus::cases())
            ->map(fn (PropertyStatus $status) => [
                'status' => $status,
                'count' => (clone $propertiesQuery)->where('status', $status->value)->count(),
            ])
            ->filter(fn (array $row) => $row['count'] > 0)
            ->values();

        $topProperties = (clone $propertiesQuery)
            ->with(['city', 'neighborhood', 'images'])
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $recentInquiries = Inquiry::query()
            ->whereIn('property_id', $propertyIds)
            ->with('property')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', [
            'stats' => $stats,
            'viewTrend' => $viewTrend,
            'statusBreakdown' => $statusBreakdown,
            'topProperties' => $topProperties,
            'recentInquiries' => $recentInquiries,
            'agency' => $agency,
            'subscription' => $user->activeSubscription(),
            'plan' => $user->currentPlan() ?? Plan::free(),
        ]);
    }

    private function buyerDashboard(Request $request): View
    {
        $user = $request->user();

        $favorites = $user->favorites()
            ->with(['city', 'neighborhood', 'images', 'agency'])
            ->latest('favorites.created_at')
            ->take(3)
            ->get();

        $unreadMessages = $user->conversationsAsBuyer()->get()
            ->sum(fn ($conversation) => $conversation->unreadCountFor($user));

        $recommended = Property::query()
            ->visible()
            ->available()
            ->with(['city', 'neighborhood', 'images', 'agency'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'favorites' => $user->favorites()->count(),
            'conversations' => $user->conversationsAsBuyer()->count(),
            'unread_messages' => $unreadMessages,
            'inquiries' => $user->inquiries()->count(),
        ];

        return view('dashboard.buyer', compact('favorites', 'recommended', 'stats'));
    }
}
