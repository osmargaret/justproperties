<?php

namespace App\Services\Properties;

use App\Models\Category;
use App\Models\Property;
class CountsPublishedPropertiesByCategory
{
    /** @var list<string> */
    public const CAROUSEL_CATEGORY_SLUGS = [
        'landed-properties',
        'uncompleted-properties',
        'completed-properties',
        'rent-lease',
        'short-let',
        'facilities',
    ];

    /**
     * @return array<string, int>
     */
    public function counts(): array
    {
        $slugToId = Category::query()
            ->whereIn('slug', self::CAROUSEL_CATEGORY_SLUGS)
            ->pluck('id', 'slug');

        $counts = Property::query()
            ->selectRaw('category_id, count(*) as aggregate')
            ->visibleToGuests()
            ->whereIn('category_id', $slugToId->values())
            ->groupBy('category_id')
            ->pluck('aggregate', 'category_id');

        $result = [];
        foreach (self::CAROUSEL_CATEGORY_SLUGS as $slug) {
            $categoryId = $slugToId->get($slug);
            $result[$slug] = $categoryId ? (int) ($counts[$categoryId] ?? 0) : 0;
        }

        return $result;
    }

    /**
     * @param  array<string, int>  $counts
     * @return array<string, string|null>
     */
    public function badges(array $counts): array
    {
        return collect($counts)
            ->mapWithKeys(fn (int $count, string $slug) => [
                $slug => FormatsCategoryPropertyCountBadge::format(
                    $count,
                    $slug === 'facilities' ? 'Facilities' : 'Properties',
                ),
            ])
            ->all();
    }
}