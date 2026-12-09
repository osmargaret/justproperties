@props(['property', 'featuredPropertyId' => null])

@php
    $rentFreq = $property->featureValue('rent_amount_frequency');
    $freqSuffix = match (strtolower(trim($rentFreq ?? ''))) {
        'per annum', 'per year', 'yearly', 'annually', 'year' => '/year',
        'per month', 'monthly', 'month' => '/month',
        'per week', 'weekly', 'week' => '/week',
        'per day', 'daily', 'day' => '/day',
        'per night', 'nightly', 'night' => '/night',
        'per quarter', 'quarterly', 'quarter' => '/quarter',
        default => $rentFreq ? '/' . strtolower(trim(str_ireplace(['per ', 'Per '], '', $rentFreq))) : '',
    };
    $ownerName = $property->contact_name ?: ($property->user?->name ?? 'Property owner');
    $showBoosted = $property->relationLoaded('promotions')
        ? $property->promotions->contains(fn ($p) => $p->isActive())
        : false;
    $detailUrl = route('property.show', $property);
    if ($featuredPropertyId) {
        $detailUrl .= '?fp='.$featuredPropertyId;
    }
@endphp

<div class="group bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 hover:border-emerald-200">
    <div class="relative h-48 sm:h-64 overflow-hidden">
        <a href="{{ $detailUrl }}">
            <img src="{{ $property->media->first()?->url ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" alt="{{ $property->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
        </a>

        @if($showBoosted)
        <div class="absolute top-3 sm:top-4 left-0 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white px-3 sm:px-4 py-1 sm:py-1.5 text-[10px] sm:text-xs font-bold transform -skew-x-12 shadow-lg">
            <span class="inline-block transform skew-x-12">⭐ BOOSTED</span>
        </div>
        @endif

        <div class="absolute top-3 sm:top-4 right-3 sm:right-4">
            <span class="inline-block px-2.5 sm:px-3 py-1 bg-emerald-500 text-white text-[10px] sm:text-xs font-semibold rounded-full whitespace-nowrap">Available</span>
        </div>
        <div class="absolute bottom-3 sm:bottom-4 right-3 sm:right-4 bg-black/60 backdrop-blur-sm px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full flex items-center space-x-1.5 sm:space-x-2">
            <i class="ri-eye-line text-white text-xs sm:text-sm"></i>
            <span class="text-white text-[10px] sm:text-xs font-medium whitespace-nowrap">{{ number_format($property->viewed_by_users_count ?? 0) }} views</span>
        </div>
    </div>
    <div class="p-4 sm:p-6 space-y-3 sm:space-y-4">
        <div>
            <a href="{{ $detailUrl }}">
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-1.5 sm:mb-2 line-clamp-1 hover:text-emerald-600 transition">{{ $property->name }}</h3>
            </a>
            <div class="flex items-center text-gray-600 text-xs sm:text-sm">
                <i class="ri-map-pin-line mr-1"></i>
                <span class="line-clamp-1">{{ $property->display_location }}</span>
            </div>
        </div>
        <div class="text-2xl sm:text-3xl font-bold text-emerald-600 flex items-baseline gap-1">
            <span>{{ $property->currency ?? '₦' }}{{ number_format((float) $property->cost) }}</span>
            @if($freqSuffix)
                <span class="text-xs sm:text-sm font-normal text-gray-500">{{ $freqSuffix }}</span>
            @endif
        </div>
        <div class="flex gap-4 text-gray-500 text-xs sm:text-sm">
            <span><i class="ri-hotel-bed-line"></i> {{ $property->featureValue('bedrooms') ?? 'N/A' }} Beds</span>
            <span><i class="ri-drop-line"></i> {{ $property->featureValue('bathrooms') ?? 'N/A' }} Baths</span>
        </div>
        <div class="flex items-center space-x-3 pt-3 sm:pt-4 border-t border-gray-100">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold flex-shrink-0">
                {{ strtoupper(mb_substr($ownerName, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center space-x-1">
                    <span class="text-xs sm:text-sm font-semibold text-gray-900 truncate">{{ $ownerName }}</span>
                    @if($property->user?->verified_at)
                        <i class="ri-verified-badge-fill text-blue-500 text-sm sm:text-base flex-shrink-0"></i>
                    @endif
                </div>
                <p class="text-[10px] sm:text-xs text-gray-500 whitespace-nowrap">Property Owner</p>
            </div>
        </div>
        <div class="space-y-2 pt-1 sm:pt-2">
            @if($property->contact_whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $property->contact_whatsapp) }}" target="_blank" rel="noopener noreferrer" class="w-full py-2.5 sm:py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl whitespace-nowrap text-sm">
                <i class="ri-whatsapp-line text-base sm:text-lg"></i><span>WhatsApp Owner</span>
            </a>
            @endif
            <div class="flex space-x-2">
                @if($property->contact_phone)
                <a href="tel:{{ $property->contact_phone }}" class="flex-1 py-2 sm:py-2.5 border-2 border-gray-200 hover:border-emerald-600 text-gray-700 hover:text-emerald-600 font-medium rounded-xl transition-all duration-300 flex items-center justify-center space-x-1.5 sm:space-x-2 whitespace-nowrap">
                    <i class="ri-phone-line text-sm"></i><span class="text-xs sm:text-sm">Call</span>
                </a>
                @endif
                @if($property->contact_email)
                <a href="mailto:{{ $property->contact_email }}" class="flex-1 py-2 sm:py-2.5 border-2 border-gray-200 hover:border-emerald-600 text-gray-700 hover:text-emerald-600 font-medium rounded-xl transition-all duration-300 flex items-center justify-center space-x-1.5 sm:space-x-2 whitespace-nowrap">
                    <i class="ri-mail-line text-sm"></i><span class="text-xs sm:text-sm">Email</span>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>