<?php

namespace App\Livewire\Seller;

use App\Models\Promotion;
use App\Models\Property;
use App\Services\Properties\DeletesSellerProperty;
use App\Services\Promotions\TransfersPromotionToProperty;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class DeleteProperty extends Component
{
    public Property $property;

    public string $name_challenge = '';

    /**
     * @var array<int, array{action: string, target_property_id?: int|null}>
     */
    public array $promotion_decisions = [];

    public function mount(Property $property): void
    {
        $user = Auth::user();
        if (! $property->isOwnedBy($user)) {
            abort(403);
        }

        $this->property = $property->load([
            'promotions.plan',
            'promotions.promotable',
            'promotions.payments',
        ]);

        foreach ($this->promotionsRequiringDecision() as $promotion) {
            $this->promotion_decisions[$promotion->id] = [
                'action' => '',
                'target_property_id' => null,
            ];
        }
    }

    /**
     * @return Collection<int, Promotion>
     */
    public function promotionsRequiringDecision(): Collection
    {
        return $this->property->promotions
            ->filter(fn (Promotion $promotion) => $promotion->requiresDecisionBeforePropertyDelete())
            ->values();
    }

    /**
     * @return Collection<int, Promotion>
     */
    public function completedPromotions(): Collection
    {
        return $this->property->promotions
            ->filter(fn (Promotion $promotion) => $promotion->status === Promotion::STATUS_COMPLETED)
            ->values();
    }

    public function eligibleTargetsFor(int $promotionId): Collection
    {
        $promotion = $this->property->promotions->firstWhere('id', $promotionId);
        if (! $promotion) {
            return new Collection;
        }

        return app(TransfersPromotionToProperty::class)
            ->eligibleTargetsFor($promotion, $this->property, Auth::user());
    }

    public function confirmDelete(DeletesSellerProperty $deletesSellerProperty): mixed
    {
        $deletesSellerProperty->delete(
            $this->property,
            Auth::user(),
            $this->promotion_decisions,
            $this->name_challenge,
        );

        session()->flash('status', __('Listing deleted successfully.'));

        return redirect()->route('seller.listed-properties');
    }

    public function render(): View
    {
        return view('livewire.seller.delete-property', [
            'requiringDecision' => $this->promotionsRequiringDecision(),
            'completedPromotions' => $this->completedPromotions(),
        ]);
    }
}