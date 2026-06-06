<?php

namespace App\Domain\Booking\Repositories;

use App\Domain\Booking\DTO\WorkDayData;
use Illuminate\Support\Collection;

interface WorkDayRepositoryInterface
{
    /**
     * @param array<int, WorkDayData> $days
     */
    public function saveForSpecialist(int $specialistId, array $days): void;

    public function forSpecialistByWeekDay(int $specialistId, int $weekDay): ?object;

    public function forSpecialist(int $specialistId): Collection;
}
