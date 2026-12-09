<?php

$path = __DIR__.'/../resources/views/livewire/guest/welcome.blade.php';
$content = file_get_contents($path);

$replacements = [
    'href="#properties"' => 'href="{{ route(\'uncompleted-properties\') }}" wire:navigate',
];

// Do carousel links one by one with context
$content = str_replace(
    "Uncompleted Structures\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Explore structural shells, building projects, and uncompleted properties at great investment prices\n                                    </p>\n                                    <a href=\"#properties\"",
    "Uncompleted Structures\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Explore structural shells, building projects, and uncompleted properties at great investment prices\n                                    </p>\n                                    <a href=\"{{ route('uncompleted-properties') }}\" wire:navigate",
    $content
);
$content = str_replace(
    "Completed Properties\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Discover move-in ready duplexes, bungalows, apartments, and luxury mansions with verified documentation\n                                    </p>\n                                    <a href=\"#properties\"",
    "Completed Properties\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Discover move-in ready duplexes, bungalows, apartments, and luxury mansions with verified documentation\n                                    </p>\n                                    <a href=\"{{ route('completed-properties') }}\" wire:navigate",
    $content
);
$content = str_replace(
    "Rented/Lease Properties\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Find residential rental homes, apartments, commercial offices, and long-term lease properties\n                                    </p>\n                                    <a href=\"#properties\"",
    "Rented/Lease Properties\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Find residential rental homes, apartments, commercial offices, and long-term lease properties\n                                    </p>\n                                    <a href=\"{{ route('rent-lease') }}\" wire:navigate",
    $content
);
$content = str_replace(
    "Short-Let Apartments\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Fully furnished luxury apartments, studio suites, and villas for daily, weekly, or monthly stays\n                                    </p>\n                                    <a href=\"#properties\"",
    "Short-Let Apartments\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Fully furnished luxury apartments, studio suites, and villas for daily, weekly, or monthly stays\n                                    </p>\n                                    <a href=\"{{ route('short-lets') }}\" wire:navigate",
    $content
);
$content = str_replace(
    "Facilities\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Explore commercial and industrial facilities including warehouses, factories, event halls, and office complexes\n                                    </p>\n                                    <a href=\"#properties\"",
    "Facilities\n                                    </h3>\n                                    <p\n                                        class=\"text-emerald-100 text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg line-clamp-2\">\n                                        Explore commercial and industrial facilities including warehouses, factories, event halls, and office complexes\n                                    </p>\n                                    <a href=\"{{ route('facilities') }}\" wire:navigate",
    $content
);

$content = str_replace(
    <<<'OLD'
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">
                                Ready to Find Your Dream Property?
                            </h3>
                            <a href="#properties"
                                class="inline-block px-6 sm:px-8 py-3 sm:py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 whitespace-nowrap text-sm sm:text-base cursor-pointer">Browse
                                All Properties</a>
OLD,
    <<<'NEW'
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">
                                Ready to List Your Property?
                            </h3>
                            <p class="text-gray-600 text-sm sm:text-base max-w-lg mx-auto">
                                Reach serious buyers and renters directly—no agent fees, full control of your listing.
                            </p>
                            <a href="{{ auth()->check() ? route('list-property') : route('login') }}"
                                @auth wire:navigate @endauth
                                class="inline-block px-6 sm:px-8 py-3 sm:py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 whitespace-nowrap text-sm sm:text-base cursor-pointer">List
                                Your Property</a>
NEW,
    $content
);

$content = preg_replace(
    '#<section id="blog".*?</section>\s*<section id="contact".*?</section>#s',
    <<<'BLOG'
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
BLOG,
    $content,
    1,
    $count
);

if ($count !== 1) {
    fwrite(STDERR, "Blog/contact replace failed count=$count\n");
    exit(1);
}

$content = str_replace(
    'Connect Directly with Property Owners',
    'Connect Directly with Property Owners Worldwide',
    $content
);

file_put_contents($path, $content);
echo "Patched carousel, CTA, blog, removed contact\n";