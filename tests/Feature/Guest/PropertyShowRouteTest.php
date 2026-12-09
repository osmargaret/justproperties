<?php

namespace Tests\Feature\Guest;

use App\Livewire\Guest\PropertyShow;
use App\Models\Category;
use App\Models\Moderation;
use App\Models\Property;
use App\Models\User;
use App\Models\ViewedProperty;
use App\Services\Visitors\VisitorIdentity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Tests\TestCase;

class PropertyShowRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_short_let_category_breadcrumb_uses_the_registered_route_name(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Short Let',
            'slug' => 'short-let',
            'is_property' => true,
        ]);
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Short Let Apartment',
            'slug' => 'short-let-apartment',
            'description' => 'A short let property.',
            'cost' => 100000,
            'is_published' => true,
        ]);

        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'action' => 'created',
            'status' => 'approved',
        ]);

        Livewire::test(PropertyShow::class, ['property' => $property])
            ->assertSee(route('short-lets'));
    }

    public function test_guest_property_views_are_recorded_once_per_visitor_cookie(): void
    {
        $user = User::factory()->create();
        $category = Category::query()->create([
            'name' => 'Short Let',
            'slug' => 'short-let',
            'is_property' => true,
        ]);
        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Viewed Property',
            'slug' => 'viewed-property',
            'description' => 'A property used to test visitor tracking.',
            'cost' => 100000,
            'is_published' => true,
        ]);

        Moderation::query()->create([
            'moderatable_type' => Property::class,
            'moderatable_id' => $property->id,
            'action' => 'created',
            'status' => 'approved',
        ]);

        $viewer = User::factory()->create();
        $visitorToken = str_repeat('c', 64);

        Livewire::withCookie(VisitorIdentity::COOKIE_NAME, $visitorToken)
            ->test(PropertyShow::class, ['property' => $property]);

        Livewire::withCookie(VisitorIdentity::COOKIE_NAME, $visitorToken)
            ->test(PropertyShow::class, ['property' => $property]);

        $this->assertDatabaseCount('viewed_properties', 1);
        $this->assertDatabaseHas('viewed_properties', [
            'user_id' => null,
            'property_id' => $property->id,
            'visitor_key' => hash('sha256', $visitorToken),
        ]);

        Auth::login($viewer);

        $this->assertDatabaseCount('viewed_properties', 1);
        $this->assertDatabaseHas('viewed_properties', [
            'user_id' => $viewer->id,
            'property_id' => $property->id,
            'visitor_key' => 'user:'.$viewer->id,
        ]);
    }
}