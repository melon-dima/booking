<?php

namespace Src\Modules\Appointment\Actions;

use App\Models\Appointment;
use Illuminate\Pagination\LengthAwarePaginator;
use Src\Modules\Appointment\Services\AppointmentService;
use Src\Modules\Appointment\Validators\AppointmentValidator;

class AppointmentAction
{
    public function __construct(
        private readonly AppointmentValidator $validator,
        private readonly AppointmentService $service,
    ) {
    }

    public function create(array $payload): Appointment
    {
        return $this->service->create($this->validator->validateCreate($payload));
    }

    public function update(int $id, array $payload): ?Appointment
    {
        return $this->service->update($id, $this->validator->validateUpdate($payload));
    }

    public function getById(int $id): ?Appointment
    {
        return $this->service->getById($id);
    }

    public function delete(int $id): bool
    {
        return $this->service->delete($id);
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        return $this->service->paginate($page, $perPage);
    }
}
