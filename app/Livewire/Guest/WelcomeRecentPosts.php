<?php

namespace App\Livewire\Guest;

use App\Services\Posts\ResolvesHomepageRecentPosts;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy]
class WelcomeRecentPosts extends Component
{
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 animate-pulse">
            @for ($i = 0; $i < 3; $i++)
                <div class="bg-gray-100 rounded-2xl h-80"></div>
            @endfor
        </div>
        HTML;
    }

    public function render(ResolvesHomepageRecentPosts $resolver): mixed
    {
        return view('livewire.guest.welcome-recent-posts', [
            'posts' => $resolver->resolve(),
        ]);
    }
}