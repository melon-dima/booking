<?php

namespace Src\Modules\Business\Jobs;

use App\Models\Business;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RebuildBusinessAnalyticsJob implements ShouldQueue
{
    use Queueable;

    public string $queue = 'business-heavy';

    public function __construct(private readonly int $businessId)
    {
    }

    public function handle(): void
    {
        $business = Business::query()->find($this->businessId);
        if (!$business) {
            return;
        }

        $payload = [
            'business_id' => $business->id,
            'specialists_count' => $business->specialists()->count(),
            'appointments_count' => $business->appointments()->count(),
            'calculated_at' => now()->toIso8601String(),
        ];

        try {
            Cache::store('redis')
                ->tags(['businesses', 'business:'.$business->id, 'analytics'])
                ->put('analytics:business:'.$business->id, $payload, now()->addHour());
        } catch (\Throwable) {
            Cache::put('businesses:analytics:'.$business->id, $payload, now()->addHour());
        }
    }
}
