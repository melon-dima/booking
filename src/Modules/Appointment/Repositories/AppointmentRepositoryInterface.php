<?php

namespace Src\Modules\Appointment\Repositories;

use App\Models\Appointment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\Appointment\DTO\CreateAppointmentDTO;
use Src\Modules\Appointment\DTO\UpdateAppointmentDTO;

interface AppointmentRepositoryInterface
{
    public function create(CreateAppointmentDTO $dto): Appointment;

    public function findById(int $id): ?Appointment;

    public function update(Appointment $appointment, UpdateAppointmentDTO $dto): Appointment;

    public function delete(Appointment $appointment): void;

    public function paginate(int $page, int $perPage): LengthAwarePaginator;
}
