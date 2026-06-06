<?php

namespace App\Domain\Booking\Repositories;

use App\Domain\Booking\DTO\CreateAppointmentData;
use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

interface AppointmentRepositoryInterface
{
    public function create(int $businessId, CreateAppointmentData $data): Appointment;

    public function existsAtSlot(int $specialistId, CarbonImmutable $date, string $time): bool;

    public function timesForSpecialistAndDate(int $specialistId, CarbonImmutable $date): Collection;
}
