<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class Activity
{
    public static function log(?Model $subject, string $event, string $description, array $properties = []): ActivityLog
    {
        return ActivityLog::create([
            'subject_type' => $subject ? $subject->getMorphClass() : null,
            'subject_id'   => $subject?->getKey(),
            'causer_id'    => auth()->id(),
            'event'        => $event,
            'description'  => $description,
            'properties'   => $properties,
            'created_at'   => now(),
        ]);
    }
}
