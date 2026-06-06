<?php

namespace Src\Modules\User\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RebuildUserAnalyticsJob implements ShouldQueue
{
    use Queueable;

    public string $queue = 'users-heavy';

    public function __construct(private readonly int $userId)
    {
    }

    public function handle(): void
    {
        $user = User::query()->find($this->userId);
        if (!$user) {
            return;
        }

        // Heavy calculations should run in background workers.
        usleep(50_000);

        $payload = [
            'user_id' => $user->id,
            'name_length' => mb_strlen($user->name),
            'calculated_at' => now()->toIso8601String(),
        ];

        try {
            Cache::store('redis')
                ->tags(['users', 'user:'.$user->id, 'analytics'])
                ->put('analytics:'.$user->id, $payload, now()->addHour());
        } catch (\Throwable) {
            Cache::put('users:analytics:'.$user->id, $payload, now()->addHour());
        }
    }
}
