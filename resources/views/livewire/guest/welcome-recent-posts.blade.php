<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
        @forelse ($posts as $post)
            <article class="group bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100">
                <a href="{{ route('post', $post) }}" class="block relative h-48 sm:h-56 overflow-hidden">
                    <img
                        src="{{ $post->media->first()?->url ?? asset('frontend/images/properties.jpg') }}"
                        alt="{{ $post->title }}"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                    />
                </a>
                <div class="p-5 sm:p-6 space-y-3">
                    @if($post->category)
                        <span class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">{{ $post->category->name }}</span>
                    @endif
                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2 group-hover:text-emerald-600 transition">
                        <a href="{{ route('post', $post) }}">{{ $post->title }}</a>
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">{{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}</p>
                    <a href="{{ route('post', $post) }}" class="inline-flex items-center space-x-2 text-emerald-600 font-semibold text-sm group-hover:space-x-3 transition-all">
                        <span>Read Article</span><i class="ri-arrow-right-line"></i>
                    </a>
                </div>
            </article>
        @empty
            <p class="col-span-full text-center text-gray-600 py-8">No articles published yet.</p>
        @endforelse
    </div>
</div>