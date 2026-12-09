<?php

namespace App\Services\Properties;

use App\Models\Category;
use App\Models\FeaturedProperty;
use App\Models\Promotion;
use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ResolvesHomepageFeaturedProperties
{
    /** @var list<string> */
    public const CATEGORY_SLUGS = [
        'landed-properties',
        'uncompleted-properties',
        'completed-properties',
        'rent-lease',
        'short-let',
        'facilities',
    ];

    private const MIN_PER_TAB = 3;

    private const MAX_PER_TAB = 6;

    private const PER_CATEGORY_ON_ALL = 3;

    public function forFilter(string $filter): Collection
    {
        if ($filter === 'all') {
            return $this->forAllTab();
        }

        if (! in_array($filter, self::CATEGORY_SLUGS, true)) {
            return collect();
        }

        return $this->forCategorySlug($filter, self::MIN_PER_TAB, self::MAX_PER_TAB);
    }

    public function forAllTab(): Collection
    {
        $merged = collect();

        foreach (self::CATEGORY_SLUGS as $slug) {
            $chunk = $this->forCategorySlug($slug, self::PER_CATEGORY_ON_ALL, self::PER_CATEGORY_ON_ALL);
            foreach ($chunk as $property) {
                if ($merged->contains('id', $property->id)) {
                    continue;
                }
                $merged->push($property);
            }
        }

        return $merged;
    }

    public function featuredPropertyIdFor(Property $property): ?int
    {
        $promotion = $property->promotions->first();

        if (! $promotion || $promotion->promotable_type !== FeaturedProperty::class) {
            return null;
        }

        return $promotion->promotable_id;
    }

    protected function forCategorySlug(string $slug, int $min, int $max): Collection
    {
        $categoryId = Category::query()->where('slug', $slug)->value('id');
        if (! $categoryId) {
            return collect();
        }

        $promoted = $this->baseQuery($categoryId)
            ->whereHas('promotions', fn (Builder $q) => $this->applyGuestFeaturedPromotionConstraints($q))
            ->get()
            ->sortByDesc(fn (Property $property) => $property->promotions->max('start_at'))
            ->take($max)
            ->values();

        $results = $promoted;
        $exclude = $promoted->pluck('id')->all();

        if ($results->count() < $min) {
            $need = $min - $results->count();
            $recent = $this->baseQuery($categoryId)
                ->when($exclude !== [], fn (Builder $q) => $q->whereNotIn('properties.id', $exclude))
                ->orderByDesc('properties.created_at')
                ->limit(min($need, $max - $results->count()))
                ->get();

            $results = $results->concat($recent);
        }

        return $results->take($max)->values();
    }

    protected function baseQuery(int $categoryId): Builder
    {
        return Property::query()
            ->where('category_id', $categoryId)
            ->visibleToGuests()
            ->with([
                'media',
                'features',
                'category',
                'country',
                'user',
                'promotions' => fn ($q) => $this->applyGuestFeaturedPromotionConstraints($q)->with('plan'),
            ])
            ->withCount('viewedByUsers');
    }

    /**
     * @param  Builder|\Illuminate\Database\Eloquent\Relations\Relation  $query
     */
    protected function applyGuestFeaturedPromotionConstraints($query)
    {
        return $query->activeForGuestFeatured();
    }
}