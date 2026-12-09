<?php

namespace App\Console\Commands;

use App\Models\FeaturedProperty;
use App\Models\Promotion;
use App\Services\Promotions\SyncsFeaturedPromotionProgress;
use Illuminate\Console\Command;

class SyncFeaturedPromotionProgressCommand extends Command
{
    protected $signature = 'promotions:sync-featured-progress';

    protected $description = 'Sync featured promotion usage from deliverable metrics and complete campaigns when targets are met';

    public function handle(SyncsFeaturedPromotionProgress $sync): int
    {
        $promotions = Promotion::query()
            ->where('status', Promotion::STATUS_ACTIVE)
            ->wherePaid()
            ->whereHas('plan', fn ($query) => $query->where('type', 'featured'))
            ->whereHasMorph('promotable', [FeaturedProperty::class], fn ($query) => $query->where('status', 'active'))
            ->with('promotable')
            ->cursor();

        $synced = 0;
        foreach ($promotions as $promotion) {
            $featured = $promotion->promotable;
            if (! $featured instanceof FeaturedProperty) {
                continue;
            }

            $sync->syncFromFeaturedProperty($featured);
            $synced++;
        }

        $this->info("Synced {$synced} featured promotion(s).");

        return self::SUCCESS;
    }
}