<?php

namespace Tests\Feature\Console;

use App\Models\Category;
use App\Models\FeaturedProperty;
use App\Models\Moderation;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SyncFeaturedPromotionProgressCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_completes_promotion_when_target_met(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create(['name' => 'L', 'slug' => 'landed-sync', 'is_property' => true]);
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Sync Prop',
            'slug' => 'sync-prop',
            'description' => 'd',
            'cost' => 1,
            'is_published' => true,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'status' => 'approved',
        ]);

        $featured = FeaturedProperty::query()->create([
            'property_id' => $property->id,
            'status' => 'active',
            'views_count' => 25,
            'target_type' => 'views',
            'target_count' => 20,
            'start_at' => now(),
        ]);

        $plan = PromotionPlan::query()->create(['name' => 'F', 'slug' => 'f-sync', 'type' => 'featured', 'features' => []]);
        $promotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => FeaturedProperty::class,
            'promotable_id' => $featured->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
            'target_type' => 'views',
            'target_count' => 20,
            'usage' => ['views' => 0],
        ]);
        $promotion->payments()->create([
            'user_id' => $user->id,
            'reference' => 'PAY-SYNC',
            'request_id' => 'rs',
            'amount' => 1,
            'total' => 1,
            'status' => 'success',
            'method' => 'card',
        ]);

        Artisan::call('promotions:sync-featured-progress');

        $promotion->refresh();
        $this->assertSame(Promotion::STATUS_COMPLETED, $promotion->status);
        $this->assertSame(25, (int) ($promotion->usage['views'] ?? 0));
    }
}