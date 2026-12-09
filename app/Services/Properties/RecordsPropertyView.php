<?php

namespace App\Services\Properties;

use App\Models\Property;
use App\Models\ViewedProperty;
use App\Services\Visitors\VisitorIdentity;
use Illuminate\Support\Facades\Auth;

class RecordsPropertyView
{
    public function __construct(private readonly VisitorIdentity $visitorIdentity) {}

    public function record(Property $property): void
    {
        $userId = Auth::id();

        ViewedProperty::query()->firstOrCreate(
            [
                'property_id' => $property->id,
                'visitor_key' => $this->visitorIdentity->forCurrentVisitor(),
            ],
            [
                'user_id' => $userId,
            ]
        );
    }
}