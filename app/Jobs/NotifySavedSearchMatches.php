<?php

namespace App\Jobs;

use App\Enums\PropertyStatus;
use App\Models\Property;
use App\Models\SavedSearch;
use App\Notifications\NewPropertyMatch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NotifySavedSearchMatches implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 60;

    public function __construct(public int $propertyId) {}

    public function handle(): void
    {
        $property = Property::query()
            ->with(['city', 'neighborhood'])
            ->find($this->propertyId);

        if (! $property || $property->status !== PropertyStatus::Available) {
            return;
        }

        SavedSearch::query()
            ->where('user_id', '!=', $property->user_id)
            ->with('user')
            ->chunkById(100, function ($searches) use ($property) {
                foreach ($searches as $search) {
                    if (! $search->user || ! $search->matches()->whereKey($property->id)->exists()) {
                        continue;
                    }

                    $search->user->notify(new NewPropertyMatch($search, $property));
                    $search->forceFill(['last_notified_at' => now()])->save();
                }
            });
    }
}
