<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\InquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $agency = $user->currentAgency();

        $propertyIds = Property::query()
            ->where(function (Builder $query) use ($user, $agency) {
                $query->where('user_id', $user->id);

                if ($agency) {
                    $query->orWhere('agency_id', $agency->id);
                }
            })
            ->pluck('id');

        $inquiries = Inquiry::query()
            ->whereIn('property_id', $propertyIds)
            ->with('property')
            ->when($request->string('status')->toString(), fn (Builder $query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = collect(InquiryStatus::cases())->mapWithKeys(fn (InquiryStatus $status) => [
            $status->value => Inquiry::query()->whereIn('property_id', $propertyIds)->where('status', $status->value)->count(),
        ]);

        return view('dashboard.inquiries.index', [
            'inquiries' => $inquiries,
            'statuses' => InquiryStatus::cases(),
            'counts' => $counts,
        ]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        abort_unless(
            $request->user()->isAdmin() || $inquiry->property?->isMine($request->user()),
            403
        );

        $data = $request->validate([
            'status' => ['required', Rule::in(array_column(InquiryStatus::cases(), 'value'))],
        ]);

        $inquiry->update($data);

        return back()->with('success', __('Inquiry marked as :status.', ['status' => $inquiry->status->label()]));
    }
}
