<?php

namespace Src\Modules\Specialist\DTO;

readonly class CreateSpecialistDTO
{
    public function __construct(
        public int $businessId,
        public string $name,
        public string $profession,
        public int $appointmentIntervalMinutes,
    ) {
    }
}
