<?php

namespace App\Livewire\Guest;

use App\Jobs\RecordFeaturedEngagementJob;
use App\Models\Property;
use App\Models\PropertyReport;
use App\Services\Properties\RecordsPropertyView;
use Livewire\Component;

class PropertyShow extends Component
{
    public Property $property;
    public bool $showReportModal = false;
    public string $reportReason = '';
    public string $reportDescription = '';

    public function mount(Property $property, RecordsPropertyView $recordsPropertyView)
    {
        $property->load(['category', 'media', 'features', 'user', 'latestModeration']);

        if (! $property->isVisibleToGuests()) {
            abort(404);
        }

        $this->property = $property;
        $recordsPropertyView->record($property);

        $featuredId = (int) request()->query('fp', 0);
        if ($featuredId > 0) {
            RecordFeaturedEngagementJob::dispatch($featuredId, $property->id, 'click');
        }
    }

    public function submitReport()
    {
        $this->validate([
            'reportReason' => 'required|string|max:255',
            'reportDescription' => 'nullable|string|max:1000',
        ]);

        PropertyReport::create([
            'property_id' => $this->property->id,
            'user_id' => auth()->id(),
            'reason' => $this->reportReason,
            'description' => $this->reportDescription,
            'status' => 'pending',
        ]);

        $this->reset(['showReportModal', 'reportReason', 'reportDescription']);
        
        session()->flash('success', 'Thank you. The property has been reported and our team will review it shortly.');
    }

    public function render()
    {
        return view('livewire.guest.property-show')->layout('layouts.app');
    }
}