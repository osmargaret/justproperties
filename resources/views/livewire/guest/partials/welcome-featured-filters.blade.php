@props(['featuredFilterOptions', 'featuredFilter'])

<div class="mb-8 sm:mb-12 -mx-4 px-4 sm:mx-0 sm:px-0">
    <div class="flex items-center sm:justify-center space-x-2 sm:space-x-3 overflow-x-auto pb-3 sm:pb-4 scrollbar-hide">
        @foreach ($featuredFilterOptions as $key => $label)
            <button
                type="button"
                wire:click="setFeaturedFilter('{{ $key }}')"
                @class([
                    'px-4 sm:px-6 py-2 sm:py-2.5 rounded-full text-xs sm:text-sm font-medium transition-all duration-300 whitespace-nowrap flex-shrink-0 cursor-pointer',
                    'bg-emerald-600 text-white shadow-lg' => $featuredFilter === $key,
                    'bg-gray-100 text-gray-700 hover:bg-gray-200' => $featuredFilter !== $key,
                ])
            >
                {{ $label }}
            </button>
        @endforeach
    </div>
</div>
<livewire:guest.welcome-featured-grid :featured-filter="$featuredFilter" :wire:key="'featured-grid-'.$featuredFilter" lazy />