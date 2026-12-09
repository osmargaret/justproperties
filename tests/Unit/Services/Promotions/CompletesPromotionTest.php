<?php

namespace Tests\Unit\Services\Promotions;

use App\Models\Category;
use App\Models\FeaturedProperty;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\Property;
use App\Models\User;
use App\Services\Promotions\CompletesPromotion;
use App\Services\Promotions\SyncsFeaturedPromotionProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompletesPromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_promotion_completes_when_view_target_met(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Landed',
            'slug' => 'landed-properties',
            'is_property' => true,
        ]);
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'P',
            'slug' => 'p',
            'description' => 'd',
            'cost' => 1,
            'is_published' => true,
        ]);

        $plan = PromotionPlan::query()->create([
            'name' => 'Featured',
            'slug' => 'featured-unit',
            'type' => 'featured',
            'features' => [],
        ]);

        $featured = FeaturedProperty::query()->create([
            'property_id' => $property->id,
            'status' => 'active',
            'target_type' => 'views',
            'target_count' => 2,
            'views_count' => 2,
            'click_count' => 0,
        ]);

        $promotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => FeaturedProperty::class,
            'promotable_id' => $featured->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
            'target_type' => 'views',
            'target_count' => 2,
            'usage' => [],
        ]);

        app(SyncsFeaturedPromotionProgress::class)->syncFromFeaturedProperty($featured->fresh());

        $promotion->refresh();
        $featured->refresh();

        $this->assertSame(Promotion::STATUS_COMPLETED, $promotion->status);
        $this->assertSame('inactive', $featured->status);
    }
}