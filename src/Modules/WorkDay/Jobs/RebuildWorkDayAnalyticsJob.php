<?php

namespace Src\Modules\WorkDay\Jobs;

use App\Models\WorkDay;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RebuildWorkDayAnalyticsJob implements ShouldQueue
{
    use Queueable;

    public string $queue = 'work-days-heavy';

    public function __construct(private readonly int $workDayId)
    {
    }

    public function handle(): void
    {
        $workDay = WorkDay::query()->find($this->workDayId);
        if (!$workDay) {
            return;
        }

        $payload = [
            'work_day_id' => $workDay->id,
            'specialist_id' => $workDay->specialist_id,
            'is_active' => $workDay->is_active,
            'calculated_at' => now()->toIso8601String(),
        ];

        try {
            Cache::store('redis')
                ->tags(['work-days', 'work-day:'.$workDay->id, 'analytics'])
                ->put('analytics:work-day:'.$workDay->id, $payload, now()->addHour());
        } catch (\Throwable) {
            Cache::put('work-days:analytics:'.$workDay->id, $payload, now()->addHour());
        }
    }
}
