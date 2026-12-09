<x-admin.page title="Promotions" description="Promotions with analytics by listing and campaign type.">
    <div class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-5">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by user..." class="rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        <input wire:model.live="dateFrom" type="date" class="rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        <input wire:model.live="dateTo" type="date" class="rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        <select wire:model.live="type" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
            <option value="">All types</option>
            @foreach ($types as $typeOption)
                <option value="{{ $typeOption }}">{{ class_basename($typeOption) }}</option>
            @endforeach
        </select>
        <select wire:model.live="status" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption }}">{{ $statusOption }}</option>
            @endforeach
        </select>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-gray-200 bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3">Date Purchased</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Property</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">View Analytics</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($promotions as $promotion)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ optional($promotion->start_at)->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">{{ $promotion->user?->name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ class_basename($promotion->promotable_type ?: $promotion->property_type ?? $promotion->plan?->type ?? 'property') }}</td>
                        <td class="px-4 py-3">
                            @if ($promotion->property)
                                <a href="{{ route('admin.properties.show', ['property' => $promotion->property->slug]) }}" class="text-emerald-600 hover:underline">{{ $promotion->property->name }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $promotion->status }}</td>
                        <td class="px-4 py-3 space-x-3">
                            <button wire:click="openAnalytics({{ $promotion->id }})" class="font-medium text-emerald-600 hover:underline">View</button>
                            @if ($promotion->status !== \App\Models\Promotion::STATUS_COMPLETED && $promotion->hasPaidPayment())
                                <button wire:click="openReassign({{ $promotion->id }})" type="button" class="font-medium text-gray-700 hover:underline">Reassign</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">No promotions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $promotions->links() }}</div>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif

    @if ($reassignPromotion)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Reassign promotion</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Move this {{ $reassignPromotion->plan?->type }} campaign from
                    <span class="font-medium">{{ $reassignPromotion->property?->name ?? '—' }}</span>
                    to another live listing owned by {{ $reassignPromotion->user?->name ?? 'the seller' }}.
                </p>
                <select wire:model="reassignTargetPropertyId" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm mb-4">
                    <option value="">Select property</option>
                    @foreach ($reassignTargets as $target)
                        <option value="{{ $target->id }}">{{ $target->name }}</option>
                    @endforeach
                </select>
                <div class="flex justify-end gap-2">
                    <button type="button" wire:click="closeReassign" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">Cancel</button>
                    <button type="button" wire:click="submitReassign" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white">Reassign</button>
                </div>
            </div>
        </div>
    @endif

    @if ($analytics)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Promotion analytics</h3>
                    <button wire:click="closeAnalytics" class="text-gray-500 hover:text-gray-700">Close</button>
                </div>
                <div class="space-y-2 text-sm text-gray-700">
                    <p><span class="font-medium">Plan:</span> {{ str_replace('_', ' ', $analytics['plan_type'] ?? '—') }}</p>
                    <p><span class="font-medium">Status:</span> {{ $analytics['promotion']->status }}</p>
                    @if (($analytics['plan_type'] ?? '') === 'featured')
                        <p><span class="font-medium">Views:</span> {{ $analytics['views'] }}</p>
                        <p><span class="font-medium">Property clicks:</span> {{ $analytics['clicks'] }}</p>
                        <p><span class="font-medium">Clicked actions:</span> {{ $analytics['clicked_actions'] }}</p>
                    @elseif (! empty($analytics['usage']))
                        <p><span class="font-medium">Usage:</span> {{ json_encode($analytics['usage']) }}</p>
                    @endif
                    <p><span class="font-medium">Target:</span> {{ $analytics['target_type'] ?? '—' }} ({{ $analytics['target_count'] ?? 0 }})</p>
                </div>
            </div>
        </div>
    @endif
</x-admin.page>
