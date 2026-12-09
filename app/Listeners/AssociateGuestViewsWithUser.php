<?php

namespace App\Listeners;

use App\Models\ViewedPost;
use App\Models\ViewedProperty;
use App\Services\Visitors\VisitorIdentity;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AssociateGuestViewsWithUser
{
    public function __construct(private readonly VisitorIdentity $visitorIdentity) {}

    public function handle(Login $event): void
    {
        $guestVisitorKey = $this->visitorIdentity->guestVisitorKey();

        if ($guestVisitorKey === null) {
            return;
        }

        $userId = (int) $event->user->getAuthIdentifier();
        $userVisitorKey = 'user:'.$userId;

        DB::transaction(function () use ($guestVisitorKey, $userId, $userVisitorKey): void {
            $this->associatePropertyViews($guestVisitorKey, $userId, $userVisitorKey);
            $this->associatePostViews($guestVisitorKey, $userId, $userVisitorKey);
        });
    }

    private function associatePropertyViews(string $guestVisitorKey, int $userId, string $userVisitorKey): void
    {
        ViewedProperty::query()
            ->whereNull('user_id')
            ->where('visitor_key', $guestVisitorKey)
            ->orderBy('id')
            ->chunkById(100, function ($views) use ($userId, $userVisitorKey): void {
                foreach ($views as $view) {
                    $existingView = ViewedProperty::query()
                        ->where('property_id', $view->property_id)
                        ->where('visitor_key', $userVisitorKey)
                        ->first();

                    if ($existingView !== null) {
                        $this->mergeDuplicate($view, $existingView);

                        continue;
                    }

                    $view->user_id = $userId;
                    $view->visitor_key = $userVisitorKey;
                    $view->save();
                }
            });
    }

    private function associatePostViews(string $guestVisitorKey, int $userId, string $userVisitorKey): void
    {
        ViewedPost::query()
            ->whereNull('user_id')
            ->where('visitor_key', $guestVisitorKey)
            ->orderBy('id')
            ->chunkById(100, function ($views) use ($userId, $userVisitorKey): void {
                foreach ($views as $view) {
                    $existingView = ViewedPost::query()
                        ->where('post_id', $view->post_id)
                        ->where('visitor_key', $userVisitorKey)
                        ->first();

                    if ($existingView !== null) {
                        $this->mergeDuplicate($view, $existingView);

                        continue;
                    }

                    $view->user_id = $userId;
                    $view->visitor_key = $userVisitorKey;
                    $view->save();
                }
            });
    }

    private function mergeDuplicate(Model $guestView, Model $userView): void
    {
        if ($guestView->updated_at->greaterThan($userView->updated_at)) {
            $userView->updated_at = $guestView->updated_at;
            $userView->saveQuietly();
        }

        $guestView->delete();
    }
}
