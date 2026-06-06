<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Booking\DTO\CreateAppointmentData;
use App\Domain\Booking\Repositories\AppointmentRepositoryInterface;
use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class EloquentAppointmentRepository implements AppointmentRepositoryInterface
{
    public function create(int $businessId, CreateAppointmentData $data): Appointment
    {
        return Appointment::query()->create([
            'business_id' => $businessId,
            'specialist_id' => $data->specialistId,
            'client_name' => $data->clientName,
            'client_phone' => $data->clientPhone,
            'appointment_date' => $data->appointmentDate,
            'appointment_time' => $data->appointmentTime,
            'status' => 'booked',
        ]);
    }

    public function existsAtSlot(int $specialistId, CarbonImmutable $date, string $time): bool
    {
        return Appointment::query()
            ->where('specialist_id', $specialistId)
            ->whereDate('appointment_date', $date->format('Y-m-d'))
            ->where('appointment_time', $time)
            ->exists();
    }

    public function timesForSpecialistAndDate(int $specialistId, CarbonImmutable $date): Collection
    {
        return Appointment::query()
            ->where('specialist_id', $specialistId)
            ->whereDate('appointment_date', $date->format('Y-m-d'))
            ->pluck('appointment_time');
    }
}
