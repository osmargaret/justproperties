<?php

namespace App\Services\Promotions;

use App\Models\FeaturedProperty;
use App\Models\Promotion;
use Illuminate\Support\Facades\RateLimiter;

class RecordsFeaturedEngagement
{
    public function __construct(
        protected SyncsFeaturedPromotionProgress $syncsFeaturedPromotionProgress,
    ) {}

    public function recordView(int $featuredPropertyId, int $propertyId): void
    {
        if (! $this->allowEngagement($featuredPropertyId, $propertyId, 'view')) {
            return;
        }

        $featured = $this->findGuestEffectiveFeatured($featuredPropertyId, $propertyId);
        if (! $featured) {
            return;
        }

        $featured->increment('views_count');
        $this->syncsFeaturedPromotionProgress->syncFromFeaturedProperty($featured->fresh());
    }

    public function recordClick(int $featuredPropertyId, int $propertyId): void
    {
        if (! $this->allowEngagement($featuredPropertyId, $propertyId, 'click')) {
            return;
        }

        $featured = $this->findGuestEffectiveFeatured($featuredPropertyId, $propertyId);
        if (! $featured) {
            return;
        }

        $featured->increment('click_count');
        $this->syncsFeaturedPromotionProgress->syncFromFeaturedProperty($featured->fresh());
    }

    protected function allowEngagement(int $featuredPropertyId, int $propertyId, string $type): bool
    {
        $key = 'featured-engagement:'.$type.':'.$featuredPropertyId.':'.$propertyId.':'.(request()->ip() ?? 'system');

        if (RateLimiter::tooManyAttempts($key, $type === 'click' ? 10 : 30)) {
            return false;
        }

        RateLimiter::hit($key, 3600);

        return true;
    }

    protected function findGuestEffectiveFeatured(int $featuredPropertyId, int $propertyId): ?FeaturedProperty
    {
        $featured = FeaturedProperty::query()->find($featuredPropertyId);
        if (! $featured || $featured->status !== 'active') {
            return null;
        }

        if ((int) $featured->property_id !== $propertyId) {
            return null;
        }

        $hasGuestPromotion = Promotion::query()
            ->activeForGuestFeatured()
            ->where('promotable_type', FeaturedProperty::class)
            ->where('promotable_id', $featured->id)
            ->exists();

        return $hasGuestPromotion ? $featured : null;
    }
}