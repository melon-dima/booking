<?php

namespace Src\Modules\Specialist\DTO;

readonly class UpdateSpecialistDTO
{
    public function __construct(
        public ?int $businessId = null,
        public ?string $name = null,
        public ?string $profession = null,
        public ?int $appointmentIntervalMinutes = null,
    ) {
    }
}
