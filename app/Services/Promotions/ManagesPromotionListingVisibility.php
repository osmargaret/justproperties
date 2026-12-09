<?php

namespace App\Services\Promotions;

use App\Models\Promotion;
use App\Models\Property;

class ManagesPromotionListingVisibility
{
    public function pauseForProperty(Property $property, string $pauseReason): void
    {
        Promotion::query()
            ->where('property_id', $property->id)
            ->wherePaid()
            ->where(function ($query): void {
                $query->whereIn('status', [Promotion::STATUS_ACTIVE, Promotion::STATUS_PROCESSING])
                    ->orWhere(fn ($paused) => $paused->pausedForListingVisibility());
            })
            ->each(function (Promotion $promotion) use ($pauseReason): void {
                $promotion->update([
                    'status' => Promotion::STATUS_PAUSED,
                    'pause_reason' => $pauseReason,
                ]);
            });
    }

    public function pauseForUnpublished(Property $property): void
    {
        $this->pauseForProperty($property, Promotion::PAUSE_REASON_LISTING_UNPUBLISHED);
    }

    public function pauseForDisapproved(Property $property): void
    {
        $this->pauseForProperty($property, Promotion::PAUSE_REASON_LISTING_DISAPPROVED);
    }

    public function resumeForPropertyIfLive(Property $property): void
    {
        if (! $property->isVisibleToGuests()) {
            return;
        }

        Promotion::query()
            ->where('property_id', $property->id)
            ->pausedForListingVisibility()
            ->each(function (Promotion $promotion): void {
                $promotion->update([
                    'status' => Promotion::STATUS_ACTIVE,
                    'pause_reason' => null,
                ]);
            });
    }
}