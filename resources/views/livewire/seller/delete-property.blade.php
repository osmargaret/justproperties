<div>
    <main class="max-w-3xl mx-auto px-4 mt-[90px] mb-12">
        @include('layouts.profile-header')

        <div class="bg-white rounded-xl shadow-md p-8 border border-red-100">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Delete listing</h1>
            <p class="text-sm text-gray-600 mb-6">
                This removes <span class="font-semibold">{{ $property->name }}</span> from the marketplace. The listing is archived (soft-deleted) and can be retained for records.
            </p>

            @if ($requiringDecision->isNotEmpty())
                <div class="mb-8 space-y-6">
                    <h2 class="text-lg font-semibold text-gray-900">Promotions on this listing</h2>
                    <p class="text-sm text-gray-600">For each active promotion, choose to move it to another of your live listings or remove the campaign and its deliverables.</p>

                    @foreach ($requiringDecision as $promotion)
                        <div class="rounded-lg border border-gray-200 p-4 space-y-4" wire:key="promo-decision-{{ $promotion->id }}">
                            <div>
                                <p class="font-medium text-gray-900">{{ $promotion->plan?->name ?? __('Promotion') }}</p>
                                <p class="text-sm text-gray-500 capitalize">{{ str_replace('_', ' ', (string) $promotion->planType()) }} · {{ $promotion->status }}</p>
                            </div>

                            <div class="flex flex-wrap gap-4 text-sm">
                                <label class="inline-flex items-center gap-2">
                                    <input type="radio" wire:model.live="promotion_decisions.{{ $promotion->id }}.action" value="reassign" />
                                    <span>Transfer to another property</span>
                                </label>
                                <label class="inline-flex items-center gap-2">
                                    <input type="radio" wire:model.live="promotion_decisions.{{ $promotion->id }}.action" value="delete" />
                                    <span>Remove promotion completely</span>
                                </label>
                            </div>

                            @if (($promotion_decisions[$promotion->id]['action'] ?? '') === 'reassign')
                                @php $targets = $this->eligibleTargetsFor($promotion->id); @endphp
                                @if ($targets->isEmpty())
                                    <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3">
                                        You need at least one other published and approved listing to transfer this promotion. Remove the promotion instead, or publish another property first.
                                    </p>
                                @else
                                    <select wire:model="promotion_decisions.{{ $promotion->id }}.target_property_id" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
                                        <option value="">Select property</option>
                                        @foreach ($targets as $target)
                                            <option value="{{ $target->id }}">{{ $target->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            @elseif (($promotion_decisions[$promotion->id]['action'] ?? '') === 'delete')
                                <p class="text-sm text-gray-600">
                                    @if ($promotion->planType() === 'blog_post')
                                        The promoted blog post will be removed.
                                    @elseif ($promotion->planType() === 'newsletter')
                                        The newsletter campaign will be removed.
                                    @else
                                        Featured placement will end for this listing.
                                    @endif
                                </p>
                            @endif

                            @error("promotion_decisions.{$promotion->id}") <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                            @error("promotion_decisions.{$promotion->id}.target_property_id") <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($completedPromotions->isNotEmpty())
                <div class="mb-8 rounded-lg bg-gray-50 border border-gray-200 p-4 text-sm text-gray-600">
                    <p class="font-medium text-gray-800 mb-2">Completed campaigns (no action required)</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($completedPromotions as $promotion)
                            <li>{{ $promotion->plan?->name ?? 'Promotion' }} ({{ $promotion->planType() }})</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="border-t border-gray-200 pt-6 space-y-4">
                <label class="block text-sm font-medium text-gray-700">
                    Type <span class="font-semibold text-gray-900">{{ $property->name }}</span> exactly to confirm
                </label>
                <input type="text" wire:model="name_challenge" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-red-500" autocomplete="off" />
                @error('name_challenge') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('seller.properties.show', $property) }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50" wire:navigate>Cancel</a>
                <button type="button" wire:click="confirmDelete" wire:confirm="This cannot be undone from your dashboard. Continue?" class="px-5 py-2.5 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700">
                    Permanently delete listing
                </button>
            </div>
        </div>
    </main>
</div>