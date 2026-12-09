<?php

namespace Tests\Feature\Member;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\Visitors\VisitorIdentity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ViewedPostHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_post_views_are_stored_once_in_history(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->get(route('post', $post))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('post', $post))
            ->assertOk();

        $this->assertDatabaseCount('viewed_posts', 1);
        $this->assertDatabaseHas('viewed_posts', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_guest_post_views_are_recorded_once_per_visitor_cookie(): void
    {
        $post = $this->createPost(User::factory()->create());
        $visitorToken = str_repeat('a', 64);

        $this->withCookie(VisitorIdentity::COOKIE_NAME, $visitorToken)
            ->get(route('post', $post))
            ->assertOk();

        $this->get(route('post', $post))->assertOk();

        $this->assertDatabaseCount('viewed_posts', 1);
        $this->assertDatabaseHas('viewed_posts', [
            'user_id' => null,
            'post_id' => $post->id,
            'visitor_key' => hash('sha256', $visitorToken),
        ]);
    }

    public function test_guest_post_view_sets_a_persistent_visitor_cookie(): void
    {
        $post = $this->createPost(User::factory()->create());

        $response = $this->get(route('post', $post));

        $response->assertOk()
            ->assertCookie(VisitorIdentity::COOKIE_NAME);

        $this->assertDatabaseCount('viewed_posts', 1);
        $this->assertDatabaseHas('viewed_posts', [
            'user_id' => null,
            'post_id' => $post->id,
        ]);
    }

    public function test_guest_post_views_are_associated_with_user_on_login(): void
    {
        $post = $this->createPost(User::factory()->create());
        $user = User::factory()->create();
        $visitorToken = str_repeat('b', 64);

        $this->withCookie(VisitorIdentity::COOKIE_NAME, $visitorToken)
            ->get(route('post', $post))
            ->assertOk();

        Auth::login($user);

        $this->assertDatabaseHas('viewed_posts', [
            'user_id' => $user->id,
            'post_id' => $post->id,
            'visitor_key' => 'user:'.$user->id,
        ]);
    }

    private function createPost(User $author): Post
    {
        $category = Category::query()->create([
            'name' => 'Blog',
            'slug' => 'blog',
            'is_property' => false,
        ]);

        return Post::query()->create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Viewed post',
            'slug' => 'viewed-post-'.$author->id,
            'content' => 'A sample article used to test member viewing history.',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
