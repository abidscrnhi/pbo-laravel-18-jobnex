<?php
namespace App\Traits;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
/** Trait reusable behaviour (Materi I): mencatat aktivitas rekrutmen & perubahan status. */
trait ActivityLogger {
    protected function logActivity(string $action, string $description, ?int $applicationId = null): ActivityLog {
        return ActivityLog::create([
            'user_id' => Auth::id(), 'application_id' => $applicationId,
            'action' => $action, 'description' => $description,
        ]);
    }
    public function getActivityHistory(?int $applicationId = null) {
        return ActivityLog::when($applicationId, fn($q) => $q->where('application_id', $applicationId))
            ->with('user')->latest()->get();
    }
}
