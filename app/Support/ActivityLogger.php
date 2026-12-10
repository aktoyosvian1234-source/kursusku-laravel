<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Mencatat aktivitas Admin dan Operator.
     */
    public static function log(
        string $action,
        string $description,
        ?string $subjectType = null,
        ?int $subjectId = null
    ): void {
        $user = Auth::user();

        // Hanya Admin dan Operator yang dicatat.
        if (!$user || !in_array($user->role, ['admin', 'operator'])) {
            return;
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'role' => $user->role,
            'action' => strtoupper($action),
            'description' => $description,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'ip_address' => request()->ip(),
        ]);
    }
}
