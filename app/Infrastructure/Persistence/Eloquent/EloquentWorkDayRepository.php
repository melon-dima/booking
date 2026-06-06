<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Booking\DTO\WorkDayData;
use App\Domain\Booking\Repositories\WorkDayRepositoryInterface;
use App\Models\WorkDay;
use Illuminate\Support\Collection;

class EloquentWorkDayRepository implements WorkDayRepositoryInterface
{
    public function saveForSpecialist(int $specialistId, array $days): void
    {
        WorkDay::query()->where('specialist_id', $specialistId)->delete();

        foreach ($days as $day) {
            WorkDay::query()->create([
                'specialist_id' => $specialistId,
                'day_of_week' => $day->dayOfWeek,
                'start_time' => $day->startTime,
                'end_time' => $day->endTime,
                'is_active' => $day->isActive,
            ]);
        }
    }

    public function forSpecialistByWeekDay(int $specialistId, int $weekDay): ?object
    {
        return WorkDay::query()
            ->where('specialist_id', $specialistId)
            ->where('day_of_week', $weekDay)
            ->where('is_active', true)
            ->first();
    }

    public function forSpecialist(int $specialistId): Collection
    {
        return WorkDay::query()
            ->where('specialist_id', $specialistId)
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->get();
    }
}
