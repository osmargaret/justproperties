<?php

namespace Tests\Feature\Guest;

use App\Livewire\Guest\WelcomeRecentPosts;
use App\Models\Category;
use App\Models\Moderation;
use App\Models\Post;
use App\Models\Property;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\User;
use App\Services\Posts\ResolvesHomepageRecentPosts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WelcomeRecentPostsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_posts_prefer_paid_blog_promotions_then_fill_with_latest(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Insights',
            'slug' => 'insights',
            'is_property' => false,
        ]);
        $propertyCategory = Category::query()->create([
            'name' => 'Landed',
            'slug' => 'landed-home-posts',
            'is_property' => true,
        ]);
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $propertyCategory->id,
            'name' => 'P',
            'slug' => 'p-home-posts',
            'description' => 'd',
            'cost' => 1,
            'is_published' => true,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'status' => 'approved',
        ]);

        $promotedPost = Post::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'property_id' => $property->id,
            'title' => 'Promoted Insight',
            'slug' => 'promoted-insight',
            'content' => 'Body',
            'status' => 'published',
            'published_at' => now()->subDays(3),
        ]);

        $newerPost = Post::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Newest Plain Article',
            'slug' => 'newest-plain-article',
            'content' => 'Body',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $plan = PromotionPlan::query()->create([
            'name' => 'Blog Boost',
            'slug' => 'blog-boost-home',
            'type' => 'blog_post',
            'features' => [],
        ]);

        $promotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => Post::class,
            'promotable_id' => $promotedPost->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
        ]);

        $promotion->payments()->create([
            'user_id' => $user->id,
            'reference' => 'PAY-HOME-BLOG',
            'request_id' => 'req_home_blog',
            'amount' => 50,
            'total' => 50,
            'status' => 'success',
            'method' => 'card',
        ]);

        $results = app(ResolvesHomepageRecentPosts::class)->resolve();

        $this->assertSame('Promoted Insight', $results->first()->title);
        $this->assertTrue($results->contains('title', 'Newest Plain Article'));
        $this->assertCount(2, $results);

        Livewire::withoutLazyLoading();
        Livewire::test(WelcomeRecentPosts::class)
            ->assertSee('Promoted Insight')
            ->assertSee('Newest Plain Article');
    }
}