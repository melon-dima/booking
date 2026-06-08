<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Booking\DTO\WorkDayData;
use App\Domain\Booking\Repositories\WorkDayRepositoryInterface;
use App\Models\ScheduleProfile;
use App\Models\WorkDay;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class EloquentWorkDayRepository implements WorkDayRepositoryInterface
{
    public function saveForSpecialist(int $specialistId, array $days): void
    {
        $today = CarbonImmutable::today()->format('Y-m-d');

        ScheduleProfile::query()
            ->where('specialist_id', $specialistId)
            ->where(function ($query): void {
                $query
                    ->whereNull('ends_on')
                    ->orWhereDate('ends_on', '>=', CarbonImmutable::today()->format('Y-m-d'));
            })
            ->update([
                'ends_on' => CarbonImmutable::today()->subDay()->format('Y-m-d'),
                'archived_at' => now(),
            ]);

        $profile = ScheduleProfile::query()->create([
            'specialist_id' => $specialistId,
            'starts_on' => $today,
            'ends_on' => null,
        ]);

        foreach ($days as $day) {
            WorkDay::query()->create([
                'specialist_id' => $specialistId,
                'schedule_profile_id' => $profile->id,
                'day_of_week' => $day->dayOfWeek,
                'start_time' => $day->startTime,
                'end_time' => $day->endTime,
                'is_active' => $day->isActive,
            ]);
        }
    }

    public function forSpecialistByWeekDay(int $specialistId, int $weekDay, CarbonImmutable $date): ?object
    {
        $profileId = ScheduleProfile::query()
            ->where('specialist_id', $specialistId)
            ->whereDate('starts_on', '<=', $date->format('Y-m-d'))
            ->where(function ($query) use ($date): void {
                $query
                    ->whereNull('ends_on')
                    ->orWhereDate('ends_on', '>=', $date->format('Y-m-d'));
            })
            ->orderByDesc('starts_on')
            ->value('id');

        if (!$profileId) {
            return null;
        }

        return WorkDay::query()
            ->where('specialist_id', $specialistId)
            ->where('schedule_profile_id', $profileId)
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
