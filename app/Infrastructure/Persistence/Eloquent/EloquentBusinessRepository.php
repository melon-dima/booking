<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Booking\DTO\RegisterBusinessData;
use App\Domain\Booking\Repositories\BusinessRepositoryInterface;
use App\Models\Business;
use Illuminate\Support\Collection;

class EloquentBusinessRepository implements BusinessRepositoryInterface
{
    public function create(RegisterBusinessData $data): Business
    {
        return Business::query()->create([
            'name' => $data->name,
            'owner_name' => $data->ownerName,
            'phone' => $data->phone,
            'description' => $data->description,
        ]);
    }

    public function allWithSpecialists(): Collection
    {
        return Business::query()
            ->with(['specialists.workDays'])
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?Business
    {
        return Business::query()->find($id);
    }
}
