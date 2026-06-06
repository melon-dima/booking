<?php

namespace App\Domain\Booking\DTO;

final readonly class CreateAppointmentData
{
    public function __construct(
        public int $specialistId,
        public string $clientName,
        public string $clientPhone,
        public string $appointmentDate,
        public string $appointmentTime,
    ) {
    }
}
