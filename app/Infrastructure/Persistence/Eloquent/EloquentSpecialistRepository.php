<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Booking\DTO\CreateSpecialistData;
use App\Domain\Booking\Repositories\SpecialistRepositoryInterface;
use App\Models\Specialist;
use Illuminate\Support\Collection;

class EloquentSpecialistRepository implements SpecialistRepositoryInterface
{
    public function create(CreateSpecialistData $data): Specialist
    {
        return Specialist::query()->create([
            'business_id' => $data->businessId,
            'name' => $data->name,
            'profession' => $data->profession,
            'appointment_interval_minutes' => $data->appointmentIntervalMinutes,
        ]);
    }

    public function findById(int $id): ?Specialist
    {
        return Specialist::query()
            ->with(['business', 'workDays'])
            ->find($id);
    }

    public function allWithBusinessAndSchedule(): Collection
    {
        return Specialist::query()
            ->with(['business', 'workDays'])
            ->orderBy('name')
            ->get();
    }
}
