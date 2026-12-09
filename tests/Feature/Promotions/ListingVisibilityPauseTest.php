<?php

namespace Tests\Feature\Promotions;

use App\Livewire\Admin\AdminPropertyDetails;
use App\Livewire\Seller\PropertyDetails;
use App\Models\Category;
use App\Models\FeaturedProperty;
use App\Models\Moderation;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use App\Services\Properties\ResolvesHomepageFeaturedProperties;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ListingVisibilityPauseTest extends TestCase
{
    use RefreshDatabase;

    public function test_unpublishing_pauses_paid_promotion_and_hides_from_homepage(): void
    {
        [$property, $promotion] = $this->seedFeaturedPromotion();

        Livewire::actingAs($property->user)
            ->test(PropertyDetails::class, ['property' => $property])
            ->call('togglePublishStatus');

        $promotion->refresh();
        $this->assertSame(Promotion::STATUS_PAUSED, $promotion->status);
        $this->assertSame(Promotion::PAUSE_REASON_LISTING_UNPUBLISHED, $promotion->pause_reason);

        $results = app(ResolvesHomepageFeaturedProperties::class)->forFilter('landed-properties');
        $this->assertFalse($results->contains('id', $property->id));
    }

    public function test_republishing_resumes_listing_visibility_pause(): void
    {
        [$property, $promotion] = $this->seedFeaturedPromotion();
        $property->update(['is_published' => false]);
        $promotion->update([
            'status' => Promotion::STATUS_PAUSED,
            'pause_reason' => Promotion::PAUSE_REASON_LISTING_UNPUBLISHED,
        ]);

        Livewire::actingAs($property->user)
            ->test(PropertyDetails::class, ['property' => $property])
            ->call('togglePublishStatus');

        $promotion->refresh();
        $this->assertSame(Promotion::STATUS_ACTIVE, $promotion->status);
        $this->assertNull($promotion->pause_reason);
    }

    public function test_admin_disapprove_pauses_promotion(): void
    {
        [$property, $promotion] = $this->seedFeaturedPromotion();
        $admin = $this->adminUser();

        Livewire::actingAs($admin)
            ->test(AdminPropertyDetails::class, ['property' => $property])
            ->call('disapprove');

        $promotion->refresh();
        $this->assertSame(Promotion::STATUS_PAUSED, $promotion->status);
        $this->assertSame(Promotion::PAUSE_REASON_LISTING_DISAPPROVED, $promotion->pause_reason);
    }

    /** @return array{0: Property, 1: Promotion} */
    protected function seedFeaturedPromotion(): array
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
            'name' => 'Pause Test Property',
            'slug' => 'pause-test-property',
            'description' => 'Desc',
            'cost' => 1000,
            'is_published' => true,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'status' => 'approved',
        ]);

        $plan = PromotionPlan::query()->create([
            'name' => 'Featured',
            'slug' => 'featured-pause',
            'type' => 'featured',
            'features' => [],
        ]);

        $featured = FeaturedProperty::query()->create([
            'property_id' => $property->id,
            'status' => 'active',
            'target_type' => 'views',
            'target_count' => 50,
            'start_at' => now(),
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
            'target_count' => 50,
        ]);

        $promotion->payments()->create([
            'user_id' => $user->id,
            'reference' => 'PAY-PAUSE-'.uniqid(),
            'request_id' => 'req',
            'amount' => 10,
            'total' => 10,
            'status' => 'success',
            'method' => 'card',
        ]);

        return [$property, $promotion];
    }

    protected function adminUser(): User
    {
        return User::factory()->adminStaff()->create();
    }
}