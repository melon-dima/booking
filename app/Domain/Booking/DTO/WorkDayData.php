<?php

namespace App\Domain\Booking\DTO;

final readonly class WorkDayData
{
    public function __construct(
        public int $dayOfWeek,
        public string $startTime,
        public string $endTime,
        public bool $isActive,
    ) {
    }
}
