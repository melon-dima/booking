<?php

namespace Src\Modules\WorkDay\DTO;

readonly class UpdateWorkDayDTO
{
    public function __construct(
        public ?int $specialistId = null,
        public ?int $dayOfWeek = null,
        public ?string $startTime = null,
        public ?string $endTime = null,
        public ?bool $isActive = null,
    ) {
    }
}
