<?php

namespace App\Services\Promotions;

use App\Models\FeaturedProperty;
use App\Models\Promotion;

class SyncsFeaturedPromotionProgress
{
    public function __construct(
        protected CompletesPromotion $completesPromotion,
    ) {}

    public function syncFromFeaturedProperty(FeaturedProperty $featured): void
    {
        $promotion = Promotion::query()
            ->where('promotable_type', FeaturedProperty::class)
            ->where('promotable_id', $featured->id)
            ->first();

        if (! $promotion || $promotion->status !== Promotion::STATUS_ACTIVE) {
            return;
        }

        $targetType = $promotion->target_type;
        if (! $targetType) {
            return;
        }

        $metric = match ($targetType) {
            'views' => (int) $featured->views_count,
            'clicks' => (int) $featured->click_count,
            default => (int) ($featured->action_counts[$targetType] ?? 0),
        };

        $usage = $promotion->usage ?? [];
        $usage[$targetType] = $metric;
        $promotion->usage = $usage;
        $promotion->save();

        $this->completesPromotion->finalizeIfTargetMet($promotion);
    }
}