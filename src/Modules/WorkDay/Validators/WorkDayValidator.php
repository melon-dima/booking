<?php

namespace Src\Modules\WorkDay\Validators;

use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Src\Modules\WorkDay\DTO\CreateWorkDayDTO;
use Src\Modules\WorkDay\DTO\UpdateWorkDayDTO;

class WorkDayValidator
{
    public function __construct(private readonly ValidationFactory $validationFactory)
    {
    }

    public function validateCreate(array $payload): CreateWorkDayDTO
    {
        $data = $this->validationFactory->make($payload, [
            'specialist_id' => ['required', 'integer', 'exists:specialists,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'is_active' => ['sometimes', 'boolean'],
        ])->validate();

        return new CreateWorkDayDTO(
            specialistId: (int) $data['specialist_id'],
            dayOfWeek: (int) $data['day_of_week'],
            startTime: $data['start_time'],
            endTime: $data['end_time'],
            isActive: (bool) ($data['is_active'] ?? true),
        );
    }

    public function validateUpdate(array $payload): UpdateWorkDayDTO
    {
        $data = $this->validationFactory->make($payload, [
            'specialist_id' => ['sometimes', 'integer', 'exists:specialists,id'],
            'day_of_week' => ['sometimes', 'integer', 'between:0,6'],
            'start_time' => ['sometimes', 'date_format:H:i'],
            'end_time' => ['sometimes', 'date_format:H:i'],
            'is_active' => ['sometimes', 'boolean'],
        ])->validate();

        return new UpdateWorkDayDTO(
            specialistId: isset($data['specialist_id']) ? (int) $data['specialist_id'] : null,
            dayOfWeek: isset($data['day_of_week']) ? (int) $data['day_of_week'] : null,
            startTime: $data['start_time'] ?? null,
            endTime: $data['end_time'] ?? null,
            isActive: array_key_exists('is_active', $data) ? (bool) $data['is_active'] : null,
        );
    }
}
