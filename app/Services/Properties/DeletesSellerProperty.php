<?php

namespace App\Services\Properties;

use App\Models\Promotion;
use App\Models\Property;
use App\Models\User;
use App\Services\Promotions\ArchivesPromotionDeliverable;
use App\Services\Promotions\TransfersPromotionToProperty;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeletesSellerProperty
{
    public function __construct(
        protected TransfersPromotionToProperty $transfersPromotionToProperty,
        protected ArchivesPromotionDeliverable $archivesPromotionDeliverable,
    ) {}

    /**
     * @param  array<int, array{action: string, target_property_id?: int|null}>  $promotionDecisions
     */
    public function delete(Property $property, User $seller, array $promotionDecisions, string $nameChallenge): void
    {
        if (! $property->isOwnedBy($seller)) {
            abort(403);
        }

        if (trim($nameChallenge) !== trim($property->name)) {
            throw ValidationException::withMessages([
                'name_challenge' => __('Type the property title exactly as shown to confirm deletion.'),
            ]);
        }

        $promotions = $property->promotions()
            ->with(['plan', 'promotable'])
            ->get();

        $requiringDecision = $promotions->filter(fn (Promotion $promotion) => $promotion->requiresDecisionBeforePropertyDelete());

        foreach ($requiringDecision as $promotion) {
            $decision = $promotionDecisions[$promotion->id] ?? null;
            if (! is_array($decision) || ! isset($decision['action'])) {
                throw ValidationException::withMessages([
                    "promotion_decisions.{$promotion->id}" => __('Choose to reassign or remove each active promotion.'),
                ]);
            }

            $action = $decision['action'];
            if ($action === 'reassign') {
                $targetId = (int) ($decision['target_property_id'] ?? 0);
                $target = Property::query()->find($targetId);
                if (! $target) {
                    throw ValidationException::withMessages([
                        "promotion_decisions.{$promotion->id}.target_property_id" => __('Select a listing to transfer this promotion to.'),
                    ]);
                }
                $this->transfersPromotionToProperty->transfer($promotion, $target, $seller);
            } elseif ($action === 'delete') {
                $this->archivesPromotionDeliverable->archive($promotion);
            } else {
                throw ValidationException::withMessages([
                    "promotion_decisions.{$promotion->id}" => __('Invalid promotion action.'),
                ]);
            }
        }

        DB::transaction(function () use ($property): void {
            $suffix = '-deleted-'.$property->id;
            $property->update([
                'is_published' => false,
                'slug' => $property->slug.$suffix,
            ]);
            $property->delete();
        });
    }
}