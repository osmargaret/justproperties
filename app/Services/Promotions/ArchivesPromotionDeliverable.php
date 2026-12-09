<?php

namespace App\Services\Promotions;

use App\Models\FeaturedProperty;
use App\Models\Newsletter;
use App\Models\Post;
use App\Models\Promotion;

class ArchivesPromotionDeliverable
{
    public function archive(Promotion $promotion): void
    {
        $deliverable = $promotion->promotable;

        if ($deliverable === null) {
            $promotion->delete();

            return;
        }

        if ($deliverable instanceof FeaturedProperty) {
            $deliverable->update(['status' => 'inactive']);
        }

        if ($deliverable instanceof Post) {
            $deliverable->delete();
        }

        if ($deliverable instanceof Newsletter) {
            $deliverable->delete();
        }

        $promotion->delete();
    }

    public function archivePending(Promotion $promotion): void
    {
        if (! $promotion->isPendingPayment()) {
            return;
        }

        $this->archive($promotion);
    }
}