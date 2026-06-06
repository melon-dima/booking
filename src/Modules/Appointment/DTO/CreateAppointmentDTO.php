<?php

namespace Src\Modules\Appointment\DTO;

readonly class CreateAppointmentDTO
{
    public function __construct(
        public int $businessId,
        public int $specialistId,
        public string $clientName,
        public string $clientPhone,
        public string $appointmentDate,
        public string $appointmentTime,
        public string $status,
    ) {
    }
}
