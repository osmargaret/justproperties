<?php

namespace App\Services\Promotions;

use App\Models\FeaturedProperty;
use App\Models\Promotion;

class CompletesPromotion
{
    public function finalizeIfTargetMet(Promotion $promotion): void
    {
        $promotion->refresh();

        if ($promotion->status !== Promotion::STATUS_ACTIVE) {
            return;
        }

        if (! $promotion->isCompleted()) {
            return;
        }

        $promotion->status = Promotion::STATUS_COMPLETED;
        $promotion->save();

        if ($promotion->promotable_type === FeaturedProperty::class && $promotion->promotable_id) {
            FeaturedProperty::query()
                ->whereKey($promotion->promotable_id)
                ->update(['status' => 'inactive']);
        }
    }
}