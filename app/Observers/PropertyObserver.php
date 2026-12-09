<?php

namespace App\Observers;

use App\Models\Moderation;
use App\Models\Property;
use App\Services\Promotions\ManagesPromotionListingVisibility;

class PropertyObserver
{
    public static bool $seeding = false;

    public function created(Property $property): void
    {
        if (self::$seeding || $property->is_published) {
            $this->createModerationRecord($property, 'created');
        }
    }

    public function updated(Property $property): void
    {
        if (
            $property->wasChanged('is_published')
            && $property->is_published
            && $property->latestModeration?->status !== 'approved'
        ) {
            $this->createModerationRecord($property, 'updated');
        }

        if ($property->wasChanged('is_published')) {
            $visibility = app(ManagesPromotionListingVisibility::class);
            if ($property->is_published) {
                $visibility->resumeForPropertyIfLive($property);
            } else {
                $visibility->pauseForUnpublished($property);
            }
        }
    }

    protected function createModerationRecord(Property $property, string $action): void
    {
        Moderation::create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'action' => $action,
            'status' => self::$seeding ? 'approved' : 'pending',
            'reason' => null,
            'moderated_by' => null,
        ]);
    }
}
