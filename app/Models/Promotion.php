<?php

namespace App\Models;

use App\Observers\PromotionObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'user_id',
    'property_id',
    'promotion_plan_id',
    'promotable_id',
    'promotable_type',
    'start_at',
    'usage',
    'status',
    'pause_reason',
    'target_type',
    'target_count',
    'content_brief',
    'audience_config',
])]
#[ObservedBy([PromotionObserver::class])]
class Promotion extends Model
{
    use SoftDeletes;

    public const PAUSE_REASON_LISTING_UNPUBLISHED = 'listing_unpublished';

    public const PAUSE_REASON_LISTING_DISAPPROVED = 'listing_disapproved';

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_PAUSED = 'paused';

    public const STATUS_COMPLETED = 'completed';

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'usage' => 'array',
            'audience_config' => 'array',
            'target_count' => 'integer',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PromotionPlan::class, 'promotion_plan_id');
    }

    public function promotable(): MorphTo
    {
        return $this->morphTo();
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'paymentable');
    }

    public function scopeWherePaid(Builder $query): Builder
    {
        return $query->whereHas('payments', fn (Builder $p) => $p->whereIn('status', ['completed', 'success']));
    }

    public function scopeWherePropertyVisibleToGuests(Builder $query): Builder
    {
        return $query->whereHas('property', fn (Builder $property) => $property->visibleToGuests());
    }

    public function scopeActiveForGuestFeatured(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_ACTIVE)
            ->wherePaid()
            ->wherePropertyVisibleToGuests()
            ->whereHas('plan', fn (Builder $p) => $p->where('type', 'featured'))
            ->whereHasMorph('promotable', [FeaturedProperty::class], fn (Builder $f) => $f->where('status', 'active'));
    }

    public function scopeActiveForGuestBlog(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_ACTIVE)
            ->wherePaid()
            ->wherePropertyVisibleToGuests()
            ->whereHas('plan', fn (Builder $p) => $p->where('type', 'blog_post'));
    }

    public function scopePausedForListingVisibility(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PAUSED)
            ->whereIn('pause_reason', [
                self::PAUSE_REASON_LISTING_UNPUBLISHED,
                self::PAUSE_REASON_LISTING_DISAPPROVED,
            ]);
    }

    public function requiresDecisionBeforePropertyDelete(): bool
    {
        if ($this->status === self::STATUS_COMPLETED) {
            return false;
        }

        if ($this->isPendingPayment()) {
            return true;
        }

        return $this->hasPaidPayment()
            && in_array($this->status, [
                self::STATUS_ACTIVE,
                self::STATUS_PROCESSING,
                self::STATUS_PAUSED,
            ], true);
    }

    public function planType(): ?string
    {
        return $this->plan?->type;
    }

    public function hasPaidPayment(): bool
    {
        return $this->payments()->whereIn('status', ['completed', 'success'])->exists();
    }

    public function pendingPayment(): ?Payment
    {
        return $this->payments()->where('status', 'pending')->latest()->first();
    }

    public function isPendingPayment(): bool
    {
        return $this->status === self::STATUS_PENDING && ! $this->hasPaidPayment();
    }

    public function isEditable(): bool
    {
        return $this->isPendingPayment();
    }

    public function isLocked(): bool
    {
        return $this->hasPaidPayment();
    }

    public function currentProgress(): int
    {
        if (! $this->target_type) {
            return 0;
        }

        return (int) ($this->usage[$this->target_type] ?? 0);
    }

    public function isCompleted(): bool
    {
        if ($this->status === self::STATUS_COMPLETED) {
            return true;
        }

        if ((int) $this->target_count <= 0) {
            return false;
        }

        return $this->currentProgress() >= (int) $this->target_count;
    }

    public function progressPercent(): int
    {
        if ((int) $this->target_count <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->currentProgress() / (int) $this->target_count) * 100));
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && $this->hasPaidPayment()
            && ! $this->isCompleted();
    }

    public function isInProgress(): bool
    {
        return in_array($this->status, [self::STATUS_ACTIVE, self::STATUS_PROCESSING], true)
            && $this->hasPaidPayment()
            && ! $this->isCompleted();
    }
}