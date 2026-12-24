<?php

namespace App\Support;

use App\Models\ActivityLog;

class ActivityLogger
{
    public static function record(
        string $action,
        string $subjectType,
        string $subjectLabel,
        ?string $description = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_label' => $subjectLabel,
            'description' => $description,
            'ip_address' => request()?->ip(),
        ]);
    }
}
