<?php

namespace Src\Modules\Specialist\Repositories;

use App\Models\Specialist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\Specialist\DTO\CreateSpecialistDTO;
use Src\Modules\Specialist\DTO\UpdateSpecialistDTO;

class EloquentSpecialistRepository implements SpecialistRepositoryInterface
{
    public function create(CreateSpecialistDTO $dto): Specialist
    {
        return Specialist::query()->create([
            'business_id' => $dto->businessId,
            'name' => $dto->name,
            'profession' => $dto->profession,
            'appointment_interval_minutes' => $dto->appointmentIntervalMinutes,
        ]);
    }

    public function findById(int $id): ?Specialist
    {
        return Specialist::query()->find($id);
    }

    public function update(Specialist $specialist, UpdateSpecialistDTO $dto): Specialist
    {
        $payload = array_filter([
            'business_id' => $dto->businessId,
            'name' => $dto->name,
            'profession' => $dto->profession,
            'appointment_interval_minutes' => $dto->appointmentIntervalMinutes,
        ], static fn (mixed $value): bool => $value !== null);

        $specialist->fill($payload);
        $specialist->save();

        return $specialist->refresh();
    }

    public function delete(Specialist $specialist): void
    {
        $specialist->delete();
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        return Specialist::query()->orderByDesc('id')->paginate(perPage: $perPage, page: $page);
    }
}
