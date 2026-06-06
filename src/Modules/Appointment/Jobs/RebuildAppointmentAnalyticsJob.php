<?php

namespace Src\Modules\Appointment\Jobs;

use App\Models\Appointment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RebuildAppointmentAnalyticsJob implements ShouldQueue
{
    use Queueable;

    public string $queue = 'appointments-heavy';

    public function __construct(private readonly int $appointmentId)
    {
    }

    public function handle(): void
    {
        $appointment = Appointment::query()->find($this->appointmentId);
        if (!$appointment) {
            return;
        }

        $payload = [
            'appointment_id' => $appointment->id,
            'status' => $appointment->status,
            'appointment_date' => $appointment->appointment_date,
            'appointment_time' => $appointment->appointment_time,
            'calculated_at' => now()->toIso8601String(),
        ];

        try {
            Cache::store('redis')
                ->tags(['appointments', 'appointment:'.$appointment->id, 'analytics'])
                ->put('analytics:appointment:'.$appointment->id, $payload, now()->addHour());
        } catch (\Throwable) {
            Cache::put('appointments:analytics:'.$appointment->id, $payload, now()->addHour());
        }
    }
}
