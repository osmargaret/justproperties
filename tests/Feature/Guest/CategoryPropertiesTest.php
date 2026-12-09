<?php

namespace Tests\Feature\Guest;

use App\Livewire\Guest\LandedProperty;
use App\Models\Category;
use App\Models\Country;
use App\Models\FeaturedProperty;
use App\Models\Moderation;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\Property;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryPropertiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_and_approved_properties_are_displayed(): void
    {
        $user = User::factory()->create();
        $country = Country::query()->firstOrCreate(['code' => 'NG'], ['name' => 'Nigeria', 'is_default' => true]);
        $state = State::query()->firstOrCreate(['slug' => 'lagos'], ['name' => 'Lagos', 'country_id' => $country->id]);
        $category = Category::query()->firstOrCreate(['slug' => 'landed-properties'], ['name' => 'Landed Properties', 'is_property' => true]);

        // 1. Published & Approved -> should be visible
        $approved = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => 'Visible Approved Property',
            'slug' => 'visible-approved-property',
            'description' => 'Visible description',
            'cost' => 5000000,
            'is_published' => true,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $approved->id,
            'status' => 'approved',
        ]);

        // 2. Published & Pending -> should NOT be visible
        $pending = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => 'Hidden Pending Property',
            'slug' => 'hidden-pending-property',
            'description' => 'Hidden description',
            'cost' => 5000000,
            'is_published' => true,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $pending->id,
            'status' => 'pending',
        ]);

        // 3. Published & Rejected -> should NOT be visible
        $rejected = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => 'Hidden Rejected Property',
            'slug' => 'hidden-rejected-property',
            'description' => 'Hidden description',
            'cost' => 5000000,
            'is_published' => true,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $rejected->id,
            'status' => 'rejected',
        ]);

        // 4. Draft & Approved -> should NOT be visible
        $draft = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => 'Hidden Draft Property',
            'slug' => 'hidden-draft-property',
            'description' => 'Hidden description',
            'cost' => 5000000,
            'is_published' => false,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $draft->id,
            'status' => 'approved',
        ]);

        Livewire::test(LandedProperty::class)
            ->assertSee($approved->name)
            ->assertDontSee($pending->name)
            ->assertDontSee($rejected->name)
            ->assertDontSee($draft->name);
    }

    public function test_promoted_property_appears_before_newer_listing_on_category_page(): void
    {
        $user = User::factory()->create();
        $country = Country::query()->firstOrCreate(['code' => 'NG'], ['name' => 'Nigeria', 'is_default' => true, 'currency_symbol' => '₦']);
        $state = State::query()->firstOrCreate(['slug' => 'lagos'], ['name' => 'Lagos', 'country_id' => $country->id]);
        $category = Category::query()->firstOrCreate(['slug' => 'landed-properties'], ['name' => 'Landed Properties', 'is_property' => true]);

        $olderPromoted = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => 'Boosted Older Listing',
            'slug' => 'boosted-older-listing',
            'description' => 'Description',
            'cost' => 1_000_000,
            'is_published' => true,
            'created_at' => now()->subDays(2),
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $olderPromoted->id,
            'status' => 'approved',
        ]);

        $newerPlain = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => 'Newer Plain Listing',
            'slug' => 'newer-plain-listing',
            'description' => 'Description',
            'cost' => 2_000_000,
            'is_published' => true,
            'created_at' => now(),
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $newerPlain->id,
            'status' => 'approved',
        ]);

        $plan = PromotionPlan::query()->create([
            'name' => 'Featured',
            'slug' => 'featured-cat-test',
            'type' => 'featured',
            'features' => [],
        ]);

        $featured = FeaturedProperty::query()->create([
            'property_id' => $olderPromoted->id,
            'status' => 'active',
            'target_type' => 'views',
            'target_count' => 100,
            'start_at' => now(),
        ]);

        $promotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $olderPromoted->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => FeaturedProperty::class,
            'promotable_id' => $featured->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
            'target_type' => 'views',
            'target_count' => 100,
        ]);

        $promotion->payments()->create([
            'user_id' => $user->id,
            'reference' => 'PAY-CAT-'.uniqid(),
            'request_id' => 'req_cat',
            'amount' => 100,
            'total' => 100,
            'status' => 'success',
            'method' => 'card',
        ]);

        $component = Livewire::test(LandedProperty::class);
        $html = $component->html();
        $this->assertLessThan(
            strpos($html, 'Newer Plain Listing'),
            strpos($html, 'Boosted Older Listing'),
            'Promoted listing should render before newer non-promoted listing.'
        );
    }
}

