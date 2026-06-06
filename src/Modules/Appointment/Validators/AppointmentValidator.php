<?php

namespace Src\Modules\Appointment\Validators;

use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Src\Modules\Appointment\DTO\CreateAppointmentDTO;
use Src\Modules\Appointment\DTO\UpdateAppointmentDTO;

class AppointmentValidator
{
    public function __construct(private readonly ValidationFactory $validationFactory)
    {
    }

    public function validateCreate(array $payload): CreateAppointmentDTO
    {
        $data = $this->validationFactory->make($payload, [
            'business_id' => ['required', 'integer', 'exists:businesses,id'],
            'specialist_id' => ['required', 'integer', 'exists:specialists,id'],
            'client_name' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'string', 'max:40'],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'status' => ['sometimes', 'string', 'max:40'],
        ])->validate();

        return new CreateAppointmentDTO(
            businessId: (int) $data['business_id'],
            specialistId: (int) $data['specialist_id'],
            clientName: $data['client_name'],
            clientPhone: $data['client_phone'],
            appointmentDate: $data['appointment_date'],
            appointmentTime: $data['appointment_time'],
            status: $data['status'] ?? 'booked',
        );
    }

    public function validateUpdate(array $payload): UpdateAppointmentDTO
    {
        $data = $this->validationFactory->make($payload, [
            'business_id' => ['sometimes', 'integer', 'exists:businesses,id'],
            'specialist_id' => ['sometimes', 'integer', 'exists:specialists,id'],
            'client_name' => ['sometimes', 'string', 'max:255'],
            'client_phone' => ['sometimes', 'string', 'max:40'],
            'appointment_date' => ['sometimes', 'date_format:Y-m-d'],
            'appointment_time' => ['sometimes', 'date_format:H:i'],
            'status' => ['sometimes', 'string', 'max:40'],
        ])->validate();

        return new UpdateAppointmentDTO(
            businessId: isset($data['business_id']) ? (int) $data['business_id'] : null,
            specialistId: isset($data['specialist_id']) ? (int) $data['specialist_id'] : null,
            clientName: $data['client_name'] ?? null,
            clientPhone: $data['client_phone'] ?? null,
            appointmentDate: $data['appointment_date'] ?? null,
            appointmentTime: $data['appointment_time'] ?? null,
            status: $data['status'] ?? null,
        );
    }
}
