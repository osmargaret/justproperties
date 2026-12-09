<?php

namespace App\Services\Posts;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ResolvesHomepageRecentPosts
{
    private const LIMIT = 3;

    public function resolve(): Collection
    {
        $promoted = Post::query()
            ->with([
                'category',
                'media',
                'promotions' => fn ($q) => $q->activeForGuestBlog(),
            ])
            ->where('status', 'published')
            ->whereHas('promotions', fn (Builder $q) => $q->activeForGuestBlog())
            ->get()
            ->sortByDesc(fn (Post $post) => $post->promotions->max('start_at'))
            ->take(self::LIMIT)
            ->values();

        $need = self::LIMIT - $promoted->count();
        if ($need <= 0) {
            return $promoted;
        }

        $exclude = $promoted->pluck('id')->all();
        $recent = Post::query()
            ->with(['category', 'media'])
            ->where('status', 'published')
            ->when($exclude !== [], fn (Builder $q) => $q->whereNotIn('id', $exclude))
            ->latest('published_at')
            ->limit($need)
            ->get();

        return $promoted->concat($recent)->values();
    }
}