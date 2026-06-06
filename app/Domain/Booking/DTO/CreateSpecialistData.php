<?php

namespace App\Domain\Booking\DTO;

final readonly class CreateSpecialistData
{
    public function __construct(
        public int $businessId,
        public string $name,
        public string $profession,
        public int $appointmentIntervalMinutes,
    ) {
    }
}
