<?php

namespace Src\Modules\Specialist\Validators;

use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Src\Modules\Specialist\DTO\CreateSpecialistDTO;
use Src\Modules\Specialist\DTO\UpdateSpecialistDTO;

class SpecialistValidator
{
    public function __construct(private readonly ValidationFactory $validationFactory)
    {
    }

    public function validateCreate(array $payload): CreateSpecialistDTO
    {
        $data = $this->validationFactory->make($payload, [
            'business_id' => ['required', 'integer', 'exists:businesses,id'],
            'name' => ['required', 'string', 'max:255'],
            'profession' => ['required', 'string', 'max:255'],
            'appointment_interval_minutes' => ['required', 'integer', 'min:10', 'max:240'],
        ])->validate();

        return new CreateSpecialistDTO(
            businessId: (int) $data['business_id'],
            name: $data['name'],
            profession: $data['profession'],
            appointmentIntervalMinutes: (int) $data['appointment_interval_minutes'],
        );
    }

    public function validateUpdate(array $payload): UpdateSpecialistDTO
    {
        $data = $this->validationFactory->make($payload, [
            'business_id' => ['sometimes', 'integer', 'exists:businesses,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'profession' => ['sometimes', 'string', 'max:255'],
            'appointment_interval_minutes' => ['sometimes', 'integer', 'min:10', 'max:240'],
        ])->validate();

        return new UpdateSpecialistDTO(
            businessId: isset($data['business_id']) ? (int) $data['business_id'] : null,
            name: $data['name'] ?? null,
            profession: $data['profession'] ?? null,
            appointmentIntervalMinutes: isset($data['appointment_interval_minutes']) ? (int) $data['appointment_interval_minutes'] : null,
        );
    }
}
