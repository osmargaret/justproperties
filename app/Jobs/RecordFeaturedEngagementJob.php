<?php

namespace App\Jobs;

use App\Services\Promotions\RecordsFeaturedEngagement;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecordFeaturedEngagementJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $featuredPropertyId,
        public int $propertyId,
        public string $type,
    ) {}

    public function handle(RecordsFeaturedEngagement $recordsFeaturedEngagement): void
    {
        if ($this->type === 'click') {
            $recordsFeaturedEngagement->recordClick($this->featuredPropertyId, $this->propertyId);

            return;
        }

        $recordsFeaturedEngagement->recordView($this->featuredPropertyId, $this->propertyId);
    }
}