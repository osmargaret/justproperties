<?php

namespace Tests\Feature\Guest;

use App\Livewire\Guest\BlogRoll;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BlogRollFeaturedTest extends TestCase
{
    use RefreshDatabase;

    public function test_featured_post_requires_paid_active_blog_promotion(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create(['name' => 'Blog', 'slug' => 'blog-cat', 'is_property' => false]);
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => Category::query()->create(['name' => 'Landed', 'slug' => 'landed-blog-test', 'is_property' => true])->id,
            'name' => 'P',
            'slug' => 'p-blog-test',
            'description' => 'd',
            'cost' => 1,
            'is_published' => true,
        ]);
        \App\Models\Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'status' => 'approved',
        ]);

        $paidPost = Post::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'user_id' => $user->id,
            'title' => 'Paid Featured Article',
            'slug' => 'paid-featured-article',
            'content' => 'Content body',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $unpaidPost = Post::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Unpaid Featured Article',
            'slug' => 'unpaid-featured-article',
            'content' => 'Content body',
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $plan = PromotionPlan::query()->create([
            'name' => 'Blog Boost',
            'slug' => 'blog-boost',
            'type' => 'blog_post',
            'features' => [],
        ]);

        $paidPromotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => Post::class,
            'promotable_id' => $paidPost->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
        ]);

        Payment::query()->create([
            'user_id' => $user->id,
            'paymentable_id' => $paidPromotion->id,
            'paymentable_type' => Promotion::class,
            'reference' => 'PAY-BLOG-PAID',
            'request_id' => 'req_blog_paid',
            'amount' => 50,
            'total' => 50,
            'status' => 'success',
            'method' => 'card',
        ]);

        Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => Post::class,
            'promotable_id' => $unpaidPost->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
        ]);

        Livewire::test(BlogRoll::class)
            ->assertSee('Paid Featured Article');
    }
}