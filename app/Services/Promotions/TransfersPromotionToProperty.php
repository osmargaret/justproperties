<?php

namespace App\Services\Promotions;

use App\Models\FeaturedProperty;
use App\Models\Post;
use App\Models\Promotion;
use App\Models\Property;
use App\Models\User;
use App\Services\Activity\LogsActivity;
use Illuminate\Validation\ValidationException;

class TransfersPromotionToProperty
{
    public function transfer(Promotion $promotion, Property $targetProperty, ?User $actingUser = null): void
    {
        $this->assertCanTransfer($promotion, $targetProperty, $actingUser);

        $fromPropertyId = $promotion->property_id;

        $promotion->property_id = $targetProperty->id;
        $promotion->save();

        $deliverable = $promotion->promotable;
        if ($deliverable instanceof FeaturedProperty) {
            $deliverable->update(['property_id' => $targetProperty->id]);
        }

        if ($deliverable instanceof Post) {
            $deliverable->update(['property_id' => $targetProperty->id]);
        }

        if ($actingUser !== null && $actingUser->is_admin) {
            app(LogsActivity::class)->record('promotion.reassigned', $promotion, [
                'from_property_id' => $fromPropertyId,
                'to_property_id' => $targetProperty->id,
            ], $actingUser);
        }
    }

    public function assertCanTransfer(Promotion $promotion, Property $targetProperty, ?User $actingUser = null): void
    {
        if ($promotion->status === Promotion::STATUS_COMPLETED) {
            throw ValidationException::withMessages([
                'target_property_id' => __('Completed promotions cannot be transferred.'),
            ]);
        }

        if ($actingUser !== null && ! $actingUser->is_admin) {
            if (! $targetProperty->isOwnedBy($actingUser)) {
                throw ValidationException::withMessages([
                    'target_property_id' => __('You can only assign promotions to your own listings.'),
                ]);
            }

            if ($promotion->user_id && (int) $promotion->user_id !== (int) $actingUser->id) {
                throw ValidationException::withMessages([
                    'target_property_id' => __('This promotion does not belong to your account.'),
                ]);
            }
        }

        if ($promotion->user_id && (int) $targetProperty->user_id !== (int) $promotion->user_id) {
            throw ValidationException::withMessages([
                'target_property_id' => __('The selected listing must belong to the promotion owner.'),
            ]);
        }

        if (! $targetProperty->isVisibleToGuests()) {
            throw ValidationException::withMessages([
                'target_property_id' => __('The selected listing must be published and approved.'),
            ]);
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Property>
     */
    public function eligibleTargetsFor(Promotion $promotion, Property $excluding, ?User $seller): \Illuminate\Database\Eloquent\Collection
    {
        $ownerId = $seller?->id ?? $promotion->user_id;

        return Property::query()
            ->where('user_id', $ownerId)
            ->whereKeyNot($excluding->id)
            ->visibleToGuests()
            ->orderBy('name')
            ->get();
    }
}