<div>
    <main>
        <section class="relative min-h-[100svh] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0">
                <img alt="Luxury Properties" class="w-full h-full object-cover object-top"
                    src="{{ asset('frontend/images/properties.jpg') }}" />
                <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/40 to-black/60"></div>
            </div>
            <div class="relative z-10 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 w-full">
                <div class="text-center space-y-6 sm:space-y-8">
                    <div class="space-y-3 sm:space-y-4">
                        <h2
                            class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold font-serif text-white leading-tight">
                            Propatis
                        </h2>
                        <p class="text-lg sm:text-xl md:text-2xl text-emerald-100 font-light px-4">
                            Connect Directly with Property Owners Worldwide
                        </p>
                    </div>
                    <form wire:submit="searchProperties" class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-2xl space-y-3 sm:space-y-4">
                        <div class="space-y-2.5 sm:space-y-3">
                            <div class="relative">
                                <i
                                    class="ri-map-pin-line absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base sm:text-lg"></i><input
                                    wire:model="location"
                                    placeholder="Location (e.g., Lekki, Maitama)"
                                    class="w-full pl-10 sm:pl-12 pr-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm"
                                    type="text" />
                            </div>
                            <div class="relative">
                                <i
                                    class="ri-home-4-line absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base sm:text-lg"></i><select
                                    wire:model="category_slug"
                                    class="w-full pl-10 sm:pl-12 pr-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 appearance-none text-sm cursor-pointer">
                                    <option value="">Property Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->slug }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_slug')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="relative">
                                <i
                                    class="ri-price-tag-3-line absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base sm:text-lg"></i><select
                                    wire:model="price_range"
                                    class="w-full pl-10 sm:pl-12 pr-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 appearance-none text-sm cursor-pointer">
                                    <option value="">Price Range</option>
                                    <option value="0-1m">Up to 1 million</option>
                                    <option value="1m-5m">1 – 5 million</option>
                                    <option value="5m-10m">5 – 10 million</option>
                                    <option value="10m-50m">10 – 50 million</option>
                                    <option value="50m-100m">50 – 100 million</option>
                                    <option value="100m+">Above 100 million</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full py-3.5 sm:py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 flex items-center justify-center space-x-2 whitespace-nowrap text-sm sm:text-base cursor-pointer">
                            <i class="ri-search-line text-base sm:text-lg"></i><span>Search Properties</span>
                        </button>
                    </form>
                </div>
            </div>
            <a href="#categories"
                class="absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 animate-bounce cursor-pointer"><i
                    class="ri-arrow-down-line text-white text-2xl sm:text-3xl"></i></a>
        </section>
        <section id="categories" class="py-14 sm:py-24 bg-stone-50 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10 sm:mb-16">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-serif text-gray-900 mb-3 sm:mb-4">
                        Explore Property Categories
                    </h2>
                    <p class="text-base sm:text-lg text-gray-600 max-w-2xl mx-auto px-4">
                        Find your perfect property from our diverse collection of
                        verified listings
                    </p>
                </div>
                <div class="relative w-full">
                    <div class="relative h-[280px] sm:h-[400px] lg:h-[460px] flex items-center justify-center">
                        <div id="slide-0"
                            class="absolute w-[85%] sm:w-[65%] lg:w-[55%] h-full transition-all duration-700 ease-in-out cursor-pointer z-10 opacity-50 scale-90 translate-x-[75%] sm:translate-x-[60%]">
                            <div
                                class="relative w-full h-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl group">
                                <img alt="Landed Properties"
                                    class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110"
                                    src="{{ asset('frontend/images/landed-properties.jpg') }}" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent">
                                </div>
                                @if ($categoryCountBadges['landed-properties'] ?? null)
                                <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-emerald-500 text-white text-xs sm:text-sm font-bold rounded-full whitespace-nowrap">{{ $categoryCountBadges['landed-properties'] }}</span>
                                </div>
                                @endif
                                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 lg:p-10">
                                    <h3
                                        class="text-xl sm:text-2xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 group-hover:text-emerald-300 transition-colors">
                                        Landed Properties
                                    </h3>
                                    <p
                                        class="text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2">
                                        Discover prime plots, dry land, serviced plots, and strategic development land with verified titles
                                    </p>
                                    <a href="{{ route('landed-properties') }}"
                                        wire:navigate
                                        class="inline-flex items-center space-x-2 text-white font-semibold text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer hover:text-emerald-300"><span
                                            class="whitespace-nowrap">View All</span><i
                                            class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                        <div id="slide-1"
                            class="absolute w-[85%] sm:w-[65%] lg:w-[55%] h-full transition-all duration-700 ease-in-out cursor-pointer z-0 opacity-0 scale-75 translate-x-0">
                            <div
                                class="relative w-full h-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl group">
                                <img alt="Uncompleted Structures"
                                    class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110"
                                    src="{{ asset('frontend/images/uncompleted-properties.jpg') }}" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent">
                                </div>
                                @if ($categoryCountBadges['uncompleted-properties'] ?? null)
                                <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-emerald-500 text-white text-xs sm:text-sm font-bold rounded-full whitespace-nowrap">{{ $categoryCountBadges['uncompleted-properties'] }}</span>
                                </div>
                                @endif
                                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 lg:p-10">
                                    <h3
                                        class="text-xl sm:text-2xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 group-hover:text-emerald-300 transition-colors">
                                        Uncompleted Structures
                                    </h3>
                                    <p
                                        class="text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2">
                                        Explore structural shells, building projects, and uncompleted properties at great investment prices
                                    </p>
                                    <a href="{{ route('uncompleted-properties') }}" wire:navigate
                                        class="inline-flex items-center space-x-2 text-white font-semibold text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer hover:text-emerald-300"><span
                                            class="whitespace-nowrap">View All</span><i
                                            class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                        <div id="slide-2"
                            class="absolute w-[85%] sm:w-[65%] lg:w-[55%] h-full transition-all duration-700 ease-in-out cursor-pointer z-0 opacity-0 scale-75 translate-x-0">
                            <div
                                class="relative w-full h-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl group">
                                <img alt="Completed Properties"
                                    class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110"
                                    src="{{ asset('frontend/images/completed-properties.jpg') }}" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent">
                                </div>
                                @if ($categoryCountBadges['completed-properties'] ?? null)
                                <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-emerald-500 text-white text-xs sm:text-sm font-bold rounded-full whitespace-nowrap">{{ $categoryCountBadges['completed-properties'] }}</span>
                                </div>
                                @endif
                                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 lg:p-10">
                                    <h3
                                        class="text-xl sm:text-2xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 group-hover:text-emerald-300 transition-colors">
                                        Completed Properties
                                    </h3>
                                    <p
                                        class="text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2">
                                        Discover move-in ready duplexes, bungalows, apartments, and luxury mansions with verified documentation
                                    </p>
                                    <a href="{{ route('completed-properties') }}" wire:navigate
                                        class="inline-flex items-center space-x-2 text-white font-semibold text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer hover:text-emerald-300"><span
                                            class="whitespace-nowrap">View All</span><i
                                            class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                        <div id="slide-3"
                            class="absolute w-[85%] sm:w-[65%] lg:w-[55%] h-full transition-all duration-700 ease-in-out cursor-pointer z-10 opacity-50 scale-90 -translate-x-[75%] sm:-translate-x-[60%]">
                            <div
                                class="relative w-full h-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl group">
                                <img alt="Rented/Lease Properties"
                                    class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110"
                                    src="{{ asset('frontend/images/rent-lease.jpg') }}" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent">
                                </div>
                                @if ($categoryCountBadges['rent-lease'] ?? null)
                                <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-emerald-500 text-white text-xs sm:text-sm font-bold rounded-full whitespace-nowrap">{{ $categoryCountBadges['rent-lease'] }}</span>
                                </div>
                                @endif
                                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 lg:p-10">
                                    <h3
                                        class="text-xl sm:text-2xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 group-hover:text-emerald-300 transition-colors">
                                        Rented/Lease Properties
                                    </h3>
                                    <p
                                        class="text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2">
                                        Find residential rental homes, apartments, commercial offices, and long-term lease properties
                                    </p>
                                    <a href="{{ route('rent-lease') }}" wire:navigate
                                        class="inline-flex items-center space-x-2 text-white font-semibold text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer hover:text-emerald-300"><span
                                            class="whitespace-nowrap">View All</span><i
                                            class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                        <div id="slide-4"
                            class="absolute w-[85%] sm:w-[65%] lg:w-[55%] h-full transition-all duration-700 ease-in-out cursor-pointer z-20 opacity-100 scale-100 translate-x-0">
                            <div
                                class="relative w-full h-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl group">
                                <img alt="Short-Let Apartments"
                                    class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110"
                                    src="{{ asset('frontend/images/shortlet.jpg') }}" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent">
                                </div>
                                @if ($categoryCountBadges['short-let'] ?? null)
                                <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-emerald-500 text-white text-xs sm:text-sm font-bold rounded-full whitespace-nowrap">{{ $categoryCountBadges['short-let'] }}</span>
                                </div>
                                @endif
                                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 lg:p-10">
                                    <h3
                                        class="text-xl sm:text-2xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 group-hover:text-emerald-300 transition-colors">
                                        Short-Let Apartments
                                    </h3>
                                    <p
                                        class="text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2">
                                        Fully furnished luxury apartments, studio suites, and villas for daily, weekly, or monthly stays
                                    </p>
                                    <a href="{{ route('short-lets') }}" wire:navigate
                                        class="inline-flex items-center space-x-2 text-white font-semibold text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer hover:text-emerald-300"><span
                                            class="whitespace-nowrap">View All</span><i
                                            class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                        <div id="slide-5"
                            class="absolute w-[85%] sm:w-[65%] lg:w-[55%] h-full transition-all duration-700 ease-in-out cursor-pointer z-20 opacity-100 scale-100 translate-x-0">
                            <div
                                class="relative w-full h-full rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl group">
                                <img alt="Facilities"
                                    class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110"
                                    src="{{ asset('frontend/images/facility.jpg') }}" />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent">
                                </div>
                                @if ($categoryCountBadges['facilities'] ?? null)
                                <div class="absolute top-4 right-4 sm:top-6 sm:right-6">
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-emerald-500 text-white text-xs sm:text-sm font-bold rounded-full whitespace-nowrap">{{ $categoryCountBadges['facilities'] }}</span>
                                </div>
                                @endif
                                <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 lg:p-10">
                                    <h3
                                        class="text-xl sm:text-2xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 group-hover:text-emerald-300 transition-colors">
                                        Facilities
                                    </h3>
                                    <p
                                        class="text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2">
                                        Explore commercial and industrial facilities including warehouses, factories, event halls, and office complexes
                                    </p>
                                    <a href="{{ route('facilities') }}" wire:navigate
                                        class="inline-flex items-center space-x-2 text-white font-semibold text-sm mt-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer hover:text-emerald-300"><span
                                            class="whitespace-nowrap">View All</span><i
                                            class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <button id="prev-btn"
                        class="absolute left-2 sm:left-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center bg-white/90 hover:bg-white text-gray-800 rounded-full shadow-lg transition-all duration-300 hover:scale-110 cursor-pointer whitespace-nowrap"
                        aria-label="Previous category">
                        <i class="ri-arrow-left-s-line text-xl sm:text-2xl"></i></button><button id="next-btn"
                        class="absolute right-2 sm:right-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center bg-white/90 hover:bg-white text-gray-800 rounded-full shadow-lg transition-all duration-300 hover:scale-110 cursor-pointer whitespace-nowrap"
                        aria-label="Next category">
                        <i class="ri-arrow-right-s-line text-xl sm:text-2xl"></i>
                    </button>
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mt-6 sm:mt-8">
                        <button id="dot-0"
                            class="transition-all duration-500 rounded-full cursor-pointer w-8 sm:w-10 h-2.5 sm:h-3 bg-emerald-500"
                            aria-label="Go to category 1"></button><button id="dot-1"
                            class="transition-all duration-500 rounded-full cursor-pointer w-2.5 sm:w-3 h-2.5 sm:h-3 bg-gray-300 hover:bg-gray-400"
                            aria-label="Go to category 2"></button><button id="dot-2"
                            class="transition-all duration-500 rounded-full cursor-pointer w-2.5 sm:w-3 h-2.5 sm:h-3 bg-gray-300 hover:bg-gray-400"
                            aria-label="Go to category 3"></button><button id="dot-3"
                            class="transition-all duration-500 rounded-full cursor-pointer w-2.5 sm:w-3 h-2.5 sm:h-3 bg-gray-300 hover:bg-gray-400"
                            aria-label="Go to category 4"></button><button id="dot-4"
                            class="transition-all duration-500 rounded-full cursor-pointer w-2.5 sm:w-3 h-2.5 sm:h-3 bg-gray-300 hover:bg-gray-400"
                            aria-label="Go to category 5"></button><button id="dot-5"
                            class="transition-all duration-500 rounded-full cursor-pointer w-2.5 sm:w-3 h-2.5 sm:h-3 bg-gray-300 hover:bg-gray-400"
                            aria-label="Go to category 6"></button>
                    </div>
                </div>
            </div>
        </section>
        <section id="properties" class="py-14 sm:py-24 bg-white scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-8 sm:mb-12">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-serif text-gray-900 mb-3 sm:mb-4">
                        Featured Properties
                    </h2>
                    <p class="text-base sm:text-lg text-gray-600 max-w-2xl mx-auto px-4">
                        Handpicked premium properties with verified owners and direct
                        contact
                    </p>
                </div>
                @include('livewire.guest.partials.welcome-featured-filters', [
                    'featuredFilterOptions' => $featuredFilterOptions,
                    'featuredFilter' => $featuredFilter,
                ])
            </div>
        </section>
        <section id="list-property" class="relative overflow-hidden scroll-mt-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[400px] lg:min-h-[600px]">
                <div class="relative overflow-hidden h-64 sm:h-80 lg:h-auto">
                    <img alt="List Your Property" class="absolute inset-0 w-full h-full object-cover"
                        src="https://readdy.ai/api/search-image?query=modern%20luxury%20property%20owner%20holding%20house%20keys%20with%20beautiful%20residential%20building%20in%20background%2C%20successful%20Nigerian%20real%20estate%20transaction%2C%20professional%20photography%20with%20warm%20golden%20hour%20lighting%20and%20simple%20clear%20sky%20background&amp;width=1200&amp;height=800&amp;seq=cta1&amp;orientation=landscape" />
                    <div class="absolute inset-0 bg-emerald-600/85"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center space-y-4 sm:space-y-6 p-6 sm:p-8">
                            <div
                                class="inline-block bg-white/10 backdrop-blur-md rounded-xl sm:rounded-2xl p-5 sm:p-8 border border-white/20">
                                <div class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-1 sm:mb-2">
                                    Zero
                                </div>
                                <p class="text-white text-sm sm:text-lg font-medium text-center leading-snug">
                                    listing fee.<br class="sm:hidden" />
                                    <span class="whitespace-nowrap">Free to list your properties.</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white flex items-center justify-center p-6 sm:p-8 lg:p-16">
                    <div class="max-w-lg space-y-6 sm:space-y-8">
                        <div class="space-y-3 sm:space-y-4">
                            <h2
                                class="text-3xl sm:text-4xl lg:text-5xl font-bold font-serif text-gray-900 leading-tight">
                                List Your Property in Minutes
                            </h2>
                            <p class="text-base sm:text-lg text-gray-600 leading-relaxed">
                                Join hundreds of property owners who trust Propatis
                                to connect with serious buyers and renters
                            </p>
                        </div>
                        <div class="space-y-3 sm:space-y-4">
                            <div class="flex items-start space-x-3 sm:space-x-4">
                                <div
                                    class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center bg-emerald-100 rounded-full flex-shrink-0">
                                    <i class="ri-check-line text-emerald-600 text-base sm:text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-base sm:text-lg font-semibold text-gray-900 mb-0.5 sm:mb-1">
                                        Direct Buyer Contact
                                    </h4>
                                    <p class="text-gray-600 text-xs sm:text-sm">
                                        Your phone and WhatsApp displayed on every listing
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 sm:space-x-4">
                                <div
                                    class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center bg-emerald-100 rounded-full flex-shrink-0">
                                    <i class="ri-check-line text-emerald-600 text-base sm:text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-base sm:text-lg font-semibold text-gray-900 mb-0.5 sm:mb-1">
                                        No Listing Fee
                                    </h4>
                                    <p class="text-gray-600 text-xs sm:text-sm">
                                        Publish your property at no cost — optional paid promotions when you want more reach
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 sm:space-x-4">
                                <div
                                    class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center bg-emerald-100 rounded-full flex-shrink-0">
                                    <i class="ri-check-line text-emerald-600 text-base sm:text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-base sm:text-lg font-semibold text-gray-900 mb-0.5 sm:mb-1">
                                        Boost for Visibility
                                    </h4>
                                    <p class="text-gray-600 text-xs sm:text-sm">
                                        Promote your listing to reach more potential buyers
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-3 sm:space-y-4">
                            <a href="{{ auth()->check() ? route('list-property') : \App\Support\Auth\LoginRedirect::listPropertyLoginUrl() }}"
                                @auth wire:navigate @endauth
                                class="inline-flex bg-white text-emerald-600 hover:bg-gray-50 px-8 py-4 rounded-lg font-semibold transition items-center gap-2 whitespace-nowrap">
                                <i class="ri-add-circle-line text-xl"></i>Start Listing
                            </a>
                            <div class="flex items-center justify-center space-x-2 text-xs sm:text-sm text-gray-500">
                                <i class="ri-gift-line"></i><span>Listing is free — you only pay if you choose a promotion</span>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-center space-x-6 sm:space-x-8 pt-4 sm:pt-6 border-t border-gray-200">
                            <div class="text-center">
                                <div class="text-xl sm:text-2xl font-bold text-emerald-600">
                                    500+
                                </div>
                                <div class="text-[10px] sm:text-xs text-gray-600 whitespace-nowrap">
                                    Active Owners
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl sm:text-2xl font-bold text-emerald-600">
                                    98%
                                </div>
                                <div class="text-[10px] sm:text-xs text-gray-600 whitespace-nowrap">
                                    Success Rate
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl sm:text-2xl font-bold text-emerald-600">
                                    24hrs
                                </div>
                                <div class="text-[10px] sm:text-xs text-gray-600 whitespace-nowrap">
                                    Avg. Approval
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-14 sm:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 sm:gap-12 items-center">
                    <div class="lg:col-span-2 space-y-4 sm:space-y-6 text-center lg:text-left">
                        <h2
                            class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold font-serif text-gray-900 leading-tight">
                            Why Choose Propatis
                        </h2>
                        <p class="text-base sm:text-lg text-gray-600 leading-relaxed">
                            A verified marketplace built for direct connections between property owners and serious buyers or renters—no agent commissions on listings.
                        </p>
                    </div>
                    <div class="lg:col-span-3">
                        <div class="grid grid-cols-2 gap-3 sm:gap-6">
                            <div
                                class="bg-gradient-to-br from-stone-50 to-white p-5 sm:p-8 rounded-xl sm:rounded-2xl border border-gray-100 hover:border-emerald-200 transition-all duration-300 hover:shadow-lg">
                                <div class="space-y-2 sm:space-y-3">
                                    <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-emerald-600">
                                        500+
                                    </div>
                                    <div class="text-sm sm:text-base lg:text-lg font-semibold text-gray-900">
                                        Active Listings
                                    </div>
                                    <div class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        Listings across multiple countries and cities
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-stone-50 to-white p-5 sm:p-8 rounded-xl sm:rounded-2xl border border-gray-100 hover:border-emerald-200 transition-all duration-300 hover:shadow-lg">
                                <div class="space-y-2 sm:space-y-3">
                                    <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-emerald-600">
                                        10,000+
                                    </div>
                                    <div class="text-sm sm:text-base lg:text-lg font-semibold text-gray-900">
                                        Monthly Visitors
                                    </div>
                                    <div class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        Serious buyers and renters
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-stone-50 to-white p-5 sm:p-8 rounded-xl sm:rounded-2xl border border-gray-100 hover:border-emerald-200 transition-all duration-300 hover:shadow-lg">
                                <div class="space-y-2 sm:space-y-3">
                                    <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-emerald-600">
                                        95%
                                    </div>
                                    <div class="text-sm sm:text-base lg:text-lg font-semibold text-gray-900">
                                        Success Rate
                                    </div>
                                    <div class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        Properties sold or rented
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-stone-50 to-white p-5 sm:p-8 rounded-xl sm:rounded-2xl border border-gray-100 hover:border-emerald-200 transition-all duration-300 hover:shadow-lg">
                                <div class="space-y-2 sm:space-y-3">
                                    <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-emerald-600">
                                        98%
                                    </div>
                                    <div class="text-sm sm:text-base lg:text-lg font-semibold text-gray-900">
                                        Owner Satisfaction
                                    </div>
                                    <div class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        Verified property owners
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative mt-10 sm:mt-16 h-48 sm:h-64 overflow-hidden rounded-2xl sm:rounded-3xl">
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-100 via-emerald-50 to-emerald-100">
                    </div>
                    <div class="absolute top-10 left-10 w-32 h-32 bg-emerald-200/40 rounded-full blur-3xl">
                    </div>
                    <div class="absolute bottom-10 right-10 w-40 h-40 bg-emerald-300/30 rounded-full blur-3xl">
                    </div>
                    <div
                        class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 bg-emerald-200/20 rounded-full blur-3xl">
                    </div>
                    <div class="relative h-full flex items-center justify-center px-4">
                        <div class="text-center space-y-3 sm:space-y-4">
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">
                                Ready to List Your Property?
                            </h3>
                            <p class="text-gray-600 text-sm sm:text-base max-w-lg mx-auto">
                                Reach serious buyers and renters directly—no agent fees, full control of your listing.
                            </p>
                            <a href="{{ auth()->check() ? route('list-property') : \App\Support\Auth\LoginRedirect::listPropertyLoginUrl() }}"
                                @auth wire:navigate @endauth
                                class="inline-block px-6 sm:px-8 py-3 sm:py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 whitespace-nowrap text-sm sm:text-base cursor-pointer">List
                                Your Property</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="blog" class="py-14 sm:py-24 bg-white scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10 sm:mb-16">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-serif text-gray-900 mb-3 sm:mb-4">
                        Real Estate Tips &amp; Insights
                    </h2>
                    <p class="text-base sm:text-lg text-gray-600 max-w-2xl mx-auto px-4">
                        Expert advice to help you make informed property decisions worldwide
                    </p>
                </div>
                <livewire:guest.welcome-recent-posts lazy />
                <div class="text-center mt-8 sm:mt-12">
                    <a href="{{ route('blog') }}" wire:navigate
                        class="inline-block px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-900 hover:bg-gray-900 text-gray-900 hover:text-white font-semibold rounded-xl transition-all duration-300 whitespace-nowrap text-sm sm:text-base cursor-pointer">View
                        All Articles</a>
                </div>
            </div>
        </section>
    </main>
</div>
@push('scripts')
    <script>
        // Property Categories Slider
        let currentSlide = 0; // Start with slide-0 (Landed Properties) as active
        const totalSlides = 6;

        // Slide positions configuration (offset = (i - currentSlide + totalSlides) % totalSlides)
        const slideConfigs = [{
                z: 20,
                opacity: 1,
                scale: 1,
                translateX: '0%',
                translateXSm: '0%'
            }, // offset 0: Active Center
            {
                z: 10,
                opacity: 0.5,
                scale: 0.9,
                translateX: '75%',
                translateXSm: '60%'
            }, // offset 1: Peek Right
            {
                z: 0,
                opacity: 0,
                scale: 0.75,
                translateX: '0%',
                translateXSm: '0%'
            }, // offset 2: Hidden
            {
                z: 0,
                opacity: 0,
                scale: 0.75,
                translateX: '0%',
                translateXSm: '0%'
            }, // offset 3: Hidden
            {
                z: 0,
                opacity: 0,
                scale: 0.75,
                translateX: '0%',
                translateXSm: '0%'
            }, // offset 4: Hidden
            {
                z: 10,
                opacity: 0.5,
                scale: 0.9,
                translateX: '-75%',
                translateXSm: '-60%'
            } // offset 5: Peek Left
        ];

        function updateSlides() {
            for (let i = 0; i < totalSlides; i++) {
                const slide = document.getElementById(`slide-${i}`);
                const config = slideConfigs[(i - currentSlide + totalSlides) % totalSlides];

                slide.style.zIndex = config.z;
                slide.style.opacity = config.opacity;
                slide.style.transform =
                    `scale(${config.scale}) translateX(${window.innerWidth >= 640 ? config.translateXSm : config.translateX})`;
            }

            // Update dots
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.getElementById(`dot-${i}`);
                if (i === currentSlide) {
                    dot.className =
                        'transition-all duration-500 rounded-full cursor-pointer w-8 sm:w-10 h-2.5 sm:h-3 bg-emerald-500';
                } else {
                    dot.className =
                        'transition-all duration-500 rounded-full cursor-pointer w-2.5 sm:w-3 h-2.5 sm:h-3 bg-gray-300 hover:bg-gray-400';
                }
            }
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlides();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlides();
        }

        function goToSlide(slideIndex) {
            currentSlide = slideIndex;
            updateSlides();
        }

        // Event listeners
        document.getElementById('next-btn').addEventListener('click', nextSlide);
        document.getElementById('prev-btn').addEventListener('click', prevSlide);

        for (let i = 0; i < totalSlides; i++) {
            document.getElementById(`dot-${i}`).addEventListener('click', () => goToSlide(i));
        }

        // Initialize
        updateSlides();
    </script>
@endpush
