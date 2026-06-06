<?php

namespace Src\Modules\Specialist\Jobs;

use App\Models\Specialist;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RebuildSpecialistAnalyticsJob implements ShouldQueue
{
    use Queueable;

    public string $queue = 'specialists-heavy';

    public function __construct(private readonly int $specialistId)
    {
    }

    public function handle(): void
    {
        $specialist = Specialist::query()->find($this->specialistId);
        if (!$specialist) {
            return;
        }

        $payload = [
            'specialist_id' => $specialist->id,
            'appointments_count' => $specialist->appointments()->count(),
            'active_work_days_count' => $specialist->workDays()->where('is_active', true)->count(),
            'calculated_at' => now()->toIso8601String(),
        ];

        try {
            Cache::store('redis')
                ->tags(['specialists', 'specialist:'.$specialist->id, 'analytics'])
                ->put('analytics:specialist:'.$specialist->id, $payload, now()->addHour());
        } catch (\Throwable) {
            Cache::put('specialists:analytics:'.$specialist->id, $payload, now()->addHour());
        }
    }
}
