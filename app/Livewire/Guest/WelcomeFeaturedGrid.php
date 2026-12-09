<?php

namespace App\Livewire\Guest;

use App\Jobs\RecordFeaturedEngagementJob;
use App\Services\Properties\ResolvesHomepageFeaturedProperties;
use Illuminate\Support\Collection;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy]
class WelcomeFeaturedGrid extends Component
{
    public string $featuredFilter = 'all';

    public function mount(string $featuredFilter = 'all'): void
    {
        $this->featuredFilter = $featuredFilter;
    }

    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-8 animate-pulse">
            @for ($i = 0; $i < 6; $i++)
                <div class="bg-gray-100 rounded-2xl h-[28rem]"></div>
            @endfor
        </div>
        HTML;
    }

    public function render(ResolvesHomepageFeaturedProperties $resolver): mixed
    {
        /** @var Collection<int, \App\Models\Property> $properties */
        $properties = $resolver->forFilter($this->featuredFilter);

        foreach ($properties as $property) {
            $featuredId = $resolver->featuredPropertyIdFor($property);
            if ($featuredId) {
                RecordFeaturedEngagementJob::dispatch($featuredId, $property->id, 'view');
            }
        }

        return view('livewire.guest.welcome-featured-grid', [
            'properties' => $properties,
            'resolver' => $resolver,
        ]);
    }
}