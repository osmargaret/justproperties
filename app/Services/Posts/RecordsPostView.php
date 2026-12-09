<?php

namespace App\Services\Posts;

use App\Models\Post;
use App\Models\ViewedPost;
use App\Services\Visitors\VisitorIdentity;
use Illuminate\Support\Facades\Auth;

class RecordsPostView
{
    public function __construct(private readonly VisitorIdentity $visitorIdentity) {}

    public function record(Post $post): void
    {
        ViewedPost::query()->updateOrCreate(
            [
                'post_id' => $post->id,
                'visitor_key' => $this->visitorIdentity->forCurrentVisitor(),
            ],
            [
                'user_id' => Auth::id(),
            ]
        );
    }
}
