<div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-8">
        @forelse ($properties as $property)
            @include('livewire.guest.partials.property-card-rich', [
                'property' => $property,
                'featuredPropertyId' => $resolver->featuredPropertyIdFor($property),
            ])
        @empty
            <p class="col-span-full text-center text-gray-600 py-12">No listings in this category yet.</p>
        @endforelse
    </div>
</div>