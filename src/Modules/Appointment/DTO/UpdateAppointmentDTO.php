<?php

namespace Src\Modules\Appointment\DTO;

readonly class UpdateAppointmentDTO
{
    public function __construct(
        public ?int $businessId = null,
        public ?int $specialistId = null,
        public ?string $clientName = null,
        public ?string $clientPhone = null,
        public ?string $appointmentDate = null,
        public ?string $appointmentTime = null,
        public ?string $status = null,
    ) {
    }
}
