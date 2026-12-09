<?php

namespace App\Livewire\Guest;

use App\Models\Category;
use App\Services\Properties\CountsPublishedPropertiesByCategory;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Welcome extends Component
{
    public string $location = '';

    public string $category_slug = '';

    public string $price_range = '';

    public string $featuredFilter = 'all';

    /** @return array<string, string> */
    public function featuredFilterOptions(): array
    {
        return [
            'all' => 'All Properties',
            'landed-properties' => 'Landed',
            'completed-properties' => 'Completed',
            'uncompleted-properties' => 'Uncompleted',
            'rent-lease' => 'Rent/Lease',
            'short-let' => 'Short-Let',
            'facilities' => 'Facilities',
        ];
    }

    public function setFeaturedFilter(string $filter): void
    {
        if (! array_key_exists($filter, $this->featuredFilterOptions())) {
            return;
        }

        $this->featuredFilter = $filter;
    }

    public function searchProperties(): mixed
    {
        $this->validate([
            'category_slug' => [
                'required',
                Rule::exists('categories', 'slug')->where('is_property', 1),
            ],
        ]);

        $routeMap = [
            'landed-properties' => 'landed-properties',
            'uncompleted-properties' => 'uncompleted-properties',
            'completed-properties' => 'completed-properties',
            'facilities' => 'facilities',
            'rent-lease' => 'rent-lease',
            'short-let' => 'short-lets',
        ];

        $targetRoute = $routeMap[$this->category_slug] ?? 'landed-properties';

        $params = [];
        if (! empty(trim($this->location))) {
            $params['city'] = trim($this->location);
        }

        if (! empty(trim($this->price_range))) {
            $params['price_range'] = trim($this->price_range);
        }

        return redirect()->route($targetRoute, array_filter($params));
    }

    public function render(CountsPublishedPropertiesByCategory $categoryCounts)
    {
        $categories = Category::query()
            ->where('is_property', true)
            ->orderBy('name', 'asc')
            ->get();

        $counts = $categoryCounts->counts();

        return view('livewire.guest.welcome', [
            'categories' => $categories,
            'featuredFilterOptions' => $this->featuredFilterOptions(),
            'categoryCountBadges' => $categoryCounts->badges($counts),
        ]);
    }
}