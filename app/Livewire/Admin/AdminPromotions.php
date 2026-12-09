<?php

namespace App\Livewire\Admin;

use App\Models\FeaturedProperty;
use App\Models\Promotion;
use App\Models\Property;
use App\Services\Promotions\TransfersPromotionToProperty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class AdminPromotions extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $status = '';

    #[Url(as: 'type')]
    public string $type = '';

    #[Url(as: 'from')]
    public string $dateFrom = '';

    #[Url(as: 'to')]
    public string $dateTo = '';

    public ?int $analyticsPromotionId = null;

    public ?int $reassignPromotionId = null;

    public ?int $reassignTargetPropertyId = null;

    public function openAnalytics(int $promotionId): void
    {
        $this->analyticsPromotionId = $promotionId;
    }

    public function closeAnalytics(): void
    {
        $this->analyticsPromotionId = null;
    }

    public function openReassign(int $promotionId): void
    {
        $this->reassignPromotionId = $promotionId;
        $this->reassignTargetPropertyId = null;
    }

    public function closeReassign(): void
    {
        $this->reassignPromotionId = null;
        $this->reassignTargetPropertyId = null;
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function analyticsForPromotion(Promotion $promotion): array
    {
        $featured = $promotion->promotable instanceof FeaturedProperty
            ? $promotion->promotable
            : null;

        if ($featured === null && $promotion->plan?->type === 'featured') {
            $featured = FeaturedProperty::query()
                ->where('property_id', $promotion->property_id)
                ->latest('id')
                ->first();
        }

        $actionCounts = $featured?->action_counts ?? [];
        $clickedActions = is_array($actionCounts) ? array_sum(array_map('intval', $actionCounts)) : 0;

        $usage = $promotion->usage ?? [];
        $views = $featured
            ? (int) $featured->views_count
            : (int) ($usage['views'] ?? 0);
        $clicks = $featured
            ? (int) $featured->click_count
            : (int) ($usage['clicks'] ?? 0);

        return [
            'promotion' => $promotion,
            'plan_type' => $promotion->plan?->type,
            'views' => $views,
            'clicks' => $clicks,
            'clicked_actions' => $clickedActions,
            'action_counts' => $actionCounts,
            'usage' => $usage,
            'target_type' => $featured?->target_type ?? $promotion->target_type,
            'target_count' => $featured?->target_count ?? $promotion->target_count,
        ];
    }

    public function submitReassign(TransfersPromotionToProperty $transfer): void
    {
        $promotion = Promotion::query()->with('property')->findOrFail($this->reassignPromotionId);
        $target = Property::query()->findOrFail($this->reassignTargetPropertyId);

        $transfer->transfer($promotion, $target, Auth::user());

        session()->flash('status', __('Promotion reassigned to :name.', ['name' => $target->name]));
        $this->closeReassign();
    }

    public function render()
    {
        $promotions = Promotion::query()
            ->with(['user', 'property', 'plan'])
            ->when($this->search !== '', function (Builder $query) {
                $query->whereHas('user', fn (Builder $userQuery) => $userQuery->where('name', 'like', '%'.$this->search.'%'));
            })
            ->when($this->status !== '', fn (Builder $query) => $query->where('status', $this->status))
            ->when($this->type !== '', fn (Builder $query) => $query->where('promotable_type', $this->type))
            ->when($this->dateFrom !== '', fn (Builder $query) => $query->whereDate('start_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn (Builder $query) => $query->whereDate('start_at', '<=', $this->dateTo))
            ->latest('start_at')
            ->paginate(10);

        $analytics = null;
        if ($this->analyticsPromotionId) {
            $promotion = Promotion::query()->with(['property', 'plan', 'promotable'])->find($this->analyticsPromotionId);
            if ($promotion) {
                $analytics = $this->analyticsForPromotion($promotion);
            }
        }

        $reassignPromotion = null;
        $reassignTargets = collect();
        if ($this->reassignPromotionId) {
            $reassignPromotion = Promotion::query()->with(['property', 'plan', 'user'])->find($this->reassignPromotionId);
            if ($reassignPromotion?->property) {
                $reassignTargets = app(TransfersPromotionToProperty::class)
                    ->eligibleTargetsFor($reassignPromotion, $reassignPromotion->property, $reassignPromotion->user);
            }
        }

        return view('livewire.admin.admin-promotions', [
            'promotions' => $promotions,
            'statuses' => Promotion::query()->distinct()->pluck('status')->filter()->values(),
            'types' => Promotion::query()->distinct()->pluck('promotable_type')->filter()->values(),
            'analytics' => $analytics,
            'reassignPromotion' => $reassignPromotion,
            'reassignTargets' => $reassignTargets,
        ]);
    }
}
