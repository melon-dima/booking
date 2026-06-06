<?php

namespace Src\Modules\Appointment\Repositories;

use App\Models\Appointment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\Appointment\DTO\CreateAppointmentDTO;
use Src\Modules\Appointment\DTO\UpdateAppointmentDTO;

class EloquentAppointmentRepository implements AppointmentRepositoryInterface
{
    public function create(CreateAppointmentDTO $dto): Appointment
    {
        return Appointment::query()->create([
            'business_id' => $dto->businessId,
            'specialist_id' => $dto->specialistId,
            'client_name' => $dto->clientName,
            'client_phone' => $dto->clientPhone,
            'appointment_date' => $dto->appointmentDate,
            'appointment_time' => $dto->appointmentTime,
            'status' => $dto->status,
        ]);
    }

    public function findById(int $id): ?Appointment
    {
        return Appointment::query()->find($id);
    }

    public function update(Appointment $appointment, UpdateAppointmentDTO $dto): Appointment
    {
        $payload = array_filter([
            'business_id' => $dto->businessId,
            'specialist_id' => $dto->specialistId,
            'client_name' => $dto->clientName,
            'client_phone' => $dto->clientPhone,
            'appointment_date' => $dto->appointmentDate,
            'appointment_time' => $dto->appointmentTime,
            'status' => $dto->status,
        ], static fn (mixed $value): bool => $value !== null);

        $appointment->fill($payload);
        $appointment->save();

        return $appointment->refresh();
    }

    public function delete(Appointment $appointment): void
    {
        $appointment->delete();
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        return Appointment::query()->orderByDesc('id')->paginate(perPage: $perPage, page: $page);
    }
}
