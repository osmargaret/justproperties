<?php

namespace Tests\Unit\Models;

use App\Models\Country;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyCurrencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_currency_uses_property_country_symbol(): void
    {
        $country = Country::query()->create([
            'name' => 'Nigeria',
            'slug' => 'nigeria',
            'code' => 'NG',
            'currency_symbol' => '₦',
        ]);

        $user = User::factory()->create(['country_id' => $country->id]);
        $category = \App\Models\Category::query()->create([
            'name' => 'Landed',
            'slug' => 'landed-currency-test',
            'is_property' => true,
        ]);

        $property = Property::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'country_id' => $country->id,
            'name' => 'Test',
            'slug' => 'test-currency',
            'description' => 'd',
            'cost' => 100,
            'is_published' => true,
        ]);

        $property->load('country');

        $this->assertSame('₦', $property->currency);
    }
}