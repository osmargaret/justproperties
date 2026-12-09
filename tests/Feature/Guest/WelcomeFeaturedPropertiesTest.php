<?php

namespace Tests\Feature\Guest;

use App\Livewire\Guest\Welcome;
use App\Livewire\Guest\WelcomeFeaturedGrid;
use App\Models\Category;
use App\Models\FeaturedProperty;
use App\Models\Moderation;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\Property;
use App\Models\User;
use App\Services\Properties\ResolvesHomepageFeaturedProperties;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WelcomeFeaturedPropertiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_search_requires_category(): void
    {
        Livewire::test(Welcome::class)
            ->set('category_slug', '')
            ->call('searchProperties')
            ->assertHasErrors(['category_slug']);
    }

    public function test_homepage_does_not_include_contact_section(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertDontSee('Get in Touch', false)
            ->assertDontSee('id="contact"', false);
    }

    public function test_promoted_property_sorts_before_recent_in_category(): void
    {
        [$category, $promoted, $recent] = $this->seedLandedPair();

        $resolver = app(ResolvesHomepageFeaturedProperties::class);
        $results = $resolver->forFilter('landed-properties');

        $this->assertTrue($results->contains('id', $promoted->id));
        $this->assertSame($promoted->id, $results->first()->id);
        $this->assertTrue($results->contains('id', $recent->id));
    }

    public function test_featured_grid_lazy_component_renders_properties(): void
    {
        $this->seedLandedPair();

        Livewire::withoutLazyLoading();

        Livewire::test(WelcomeFeaturedGrid::class, ['featuredFilter' => 'landed-properties'])
            ->assertSee('Visible Promoted Property')
            ->assertSee('Recent Landed Property');
    }

    public function test_welcome_filter_switch(): void
    {
        Livewire::test(Welcome::class)
            ->call('setFeaturedFilter', 'facilities')
            ->assertSet('featuredFilter', 'facilities');
    }

    /** @return array{0: Category, 1: Property, 2: Property} */
    protected function seedLandedPair(): array
    {
        $user = User::factory()->create();
        $category = Category::query()->firstOrCreate(
            ['slug' => 'landed-properties'],
            ['name' => 'Landed Properties', 'is_property' => true]
        );

        $plan = PromotionPlan::query()->create([
            'name' => 'Featured',
            'slug' => 'featured-test',
            'type' => 'featured',
            'features' => ['views' => 100],
        ]);

        $promoted = $this->createApprovedProperty($user, $category, 'Visible Promoted Property', 'visible-promoted-property', now()->subDay());
        $recent = $this->createApprovedProperty($user, $category, 'Recent Landed Property', 'recent-landed-property');

        $featured = FeaturedProperty::query()->create([
            'property_id' => $promoted->id,
            'status' => 'active',
            'target_type' => 'views',
            'target_count' => 100,
            'start_at' => now(),
        ]);

        $promotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $promoted->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => FeaturedProperty::class,
            'promotable_id' => $featured->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
            'target_type' => 'views',
            'target_count' => 100,
            'usage' => ['views' => 0],
        ]);

        $promotion->payments()->create([
            'user_id' => $user->id,
            'reference' => 'PAY-TEST-'.uniqid(),
            'request_id' => 'req_test',
            'amount' => 100,
            'total' => 100,
            'status' => 'success',
            'method' => 'card',
        ]);

        return [$category, $promoted, $recent];
    }

    protected function createApprovedProperty(User $user, Category $category, string $name, string $slug, ?\DateTimeInterface $createdAt = null): Property
    {
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'description' => 'Test',
            'cost' => 1_000_000,
            'is_published' => true,
            'contact_name' => 'Owner',
            'contact_phone' => '08000000000',
            'contact_email' => 'owner@example.com',
            'created_at' => $createdAt ?? now(),
            'updated_at' => $createdAt ?? now(),
        ]);

        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'status' => 'approved',
        ]);

        return $property;
    }
}