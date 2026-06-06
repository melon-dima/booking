<?php

namespace Src\Modules\WorkDay\DTO;

readonly class CreateWorkDayDTO
{
    public function __construct(
        public int $specialistId,
        public int $dayOfWeek,
        public string $startTime,
        public string $endTime,
        public bool $isActive,
    ) {
    }
}
