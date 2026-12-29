<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Plan;
use App\Notifications\SubscriptionActivated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.subscription.index', [
            'plans' => Plan::query()->orderBy('sort_order')->get(),
            'subscription' => $user->activeSubscription(),
            'history' => $user->payments()->with('subscription.plan')->latest()->get(),
            'billingCycles' => BillingCycle::cases(),
        ]);
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'billing_cycle' => ['required', Rule::in(array_column(BillingCycle::cases(), 'value'))],
        ]);

        $plan = Plan::findOrFail($data['plan_id']);
        $cycle = BillingCycle::from($data['billing_cycle']);
        $user = $request->user();

        if ($plan->isFree()) {
            return back()->with('error', __('The Free plan is applied automatically when you do not have a paid subscription.'));
        }

        $user->subscriptions()->whereIn('status', [SubscriptionStatus::Active->value, SubscriptionStatus::Canceled->value])->update([
            'status' => SubscriptionStatus::Expired->value,
            'canceled_at' => now(),
        ]);

        $subscription = $user->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => SubscriptionStatus::Active->value,
            'billing_cycle' => $cycle->value,
            'price' => $plan->priceFor($cycle),
            'starts_at' => now(),
            'ends_at' => now()->addMonths($cycle->months()),
        ]);

        Payment::create([
            'subscription_id' => $subscription->id,
            'user_id' => $user->id,
            'amount' => $subscription->price,
            'currency' => 'MAD',
            'status' => 'paid',
            'method' => 'card',
            'reference' => 'PAY-'.strtoupper(Str::random(10)),
            'paid_at' => now(),
        ]);

        $user->notify(new SubscriptionActivated($subscription->load('plan')));

        return redirect()
            ->route('dashboard.subscription.index')
            ->with('success', __('Your :plan plan is now active.', ['plan' => __($plan->name)]));
    }

    public function cancel(Request $request): RedirectResponse
    {
        $subscription = $request->user()->activeSubscription();

        if (! $subscription || $subscription->status === SubscriptionStatus::Canceled) {
            return back()->with('error', __('You do not have an active paid subscription.'));
        }

        $subscription->update([
            'status' => SubscriptionStatus::Canceled->value,
            'canceled_at' => now(),
        ]);

        return back()->with('success', __('Your subscription has been canceled. You keep access until :date.', ['date' => $subscription->ends_at?->translatedFormat('M j, Y')]));
    }
}
