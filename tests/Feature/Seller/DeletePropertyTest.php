<?php

namespace Tests\Feature\Seller;

use App\Livewire\Seller\DeleteProperty;
use App\Models\Category;
use App\Models\FeaturedProperty;
use App\Models\Moderation;
use App\Models\Post;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DeletePropertyTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_soft_delete_property_and_transfer_featured_promotion(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create(['name' => 'Landed', 'slug' => 'landed-del', 'is_property' => true]);
        $blogCategory = Category::query()->create(['name' => 'Blog', 'slug' => 'blog-del', 'is_property' => false]);

        $source = $this->approvedProperty($user, $category, 'Source Listing', 'source-listing');
        $target = $this->approvedProperty($user, $category, 'Target Listing', 'target-listing');

        $plan = PromotionPlan::query()->create(['name' => 'Featured', 'slug' => 'f-del', 'type' => 'featured', 'features' => []]);
        $featured = FeaturedProperty::query()->create([
            'property_id' => $source->id,
            'status' => 'active',
            'target_type' => 'views',
            'target_count' => 10,
            'start_at' => now(),
        ]);
        $promotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $source->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => FeaturedProperty::class,
            'promotable_id' => $featured->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
        ]);
        $promotion->payments()->create([
            'user_id' => $user->id,
            'reference' => 'PAY-DEL-1',
            'request_id' => 'r1',
            'amount' => 1,
            'total' => 1,
            'status' => 'success',
            'method' => 'card',
        ]);

        Livewire::actingAs($user)
            ->test(DeleteProperty::class, ['property' => $source])
            ->set('promotion_decisions.'.$promotion->id.'.action', 'reassign')
            ->set('promotion_decisions.'.$promotion->id.'.target_property_id', $target->id)
            ->set('name_challenge', 'Source Listing')
            ->call('confirmDelete')
            ->assertRedirect(route('seller.listed-properties'));

        $this->assertSoftDeleted('properties', ['id' => $source->id]);
        $promotion->refresh();
        $featured->refresh();
        $this->assertSame($target->id, $promotion->property_id);
        $this->assertSame($target->id, $featured->property_id);
    }

    public function test_deleting_blog_promotion_soft_deletes_post(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create(['name' => 'Landed', 'slug' => 'landed-del2', 'is_property' => true]);
        $blogCategory = Category::query()->create(['name' => 'Blog', 'slug' => 'blog-del2', 'is_property' => false]);
        $property = $this->approvedProperty($user, $category, 'Blog Source', 'blog-source');

        $post = Post::query()->create([
            'user_id' => $user->id,
            'category_id' => $blogCategory->id,
            'property_id' => $property->id,
            'title' => 'Promoted Post',
            'slug' => 'promoted-post',
            'content' => 'Body',
            'status' => 'published',
        ]);

        $plan = PromotionPlan::query()->create(['name' => 'Blog', 'slug' => 'b-del', 'type' => 'blog_post', 'features' => []]);
        $promotion = Promotion::query()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'promotion_plan_id' => $plan->id,
            'promotable_type' => Post::class,
            'promotable_id' => $post->id,
            'start_at' => now(),
            'status' => Promotion::STATUS_ACTIVE,
        ]);
        $promotion->payments()->create([
            'user_id' => $user->id,
            'reference' => 'PAY-DEL-2',
            'request_id' => 'r2',
            'amount' => 1,
            'total' => 1,
            'status' => 'success',
            'method' => 'card',
        ]);

        Livewire::actingAs($user)
            ->test(DeleteProperty::class, ['property' => $property])
            ->set('promotion_decisions.'.$promotion->id.'.action', 'delete')
            ->set('name_challenge', 'Blog Source')
            ->call('confirmDelete');

        $this->assertSoftDeleted('posts', ['id' => $post->id]);
        $this->assertSoftDeleted('promotions', ['id' => $promotion->id]);
    }

    protected function approvedProperty(User $user, Category $category, string $name, string $slug): Property
    {
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'description' => 'D',
            'cost' => 1,
            'is_published' => true,
        ]);
        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'status' => 'approved',
        ]);

        return $property;
    }
}