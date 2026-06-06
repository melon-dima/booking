<?php

namespace Src\Modules\Business\Infrastructure\Persistence;

use App\Models\Business;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\Business\Domain\Repositories\BusinessRepositoryInterface;
use Src\Modules\Business\DTO\CreateBusinessDTO;
use Src\Modules\Business\DTO\UpdateBusinessDTO;

class EloquentBusinessRepository implements BusinessRepositoryInterface
{
    public function create(CreateBusinessDTO $dto): Business
    {
        return Business::query()->create([
            'name' => $dto->name,
            'owner_name' => $dto->ownerName,
            'phone' => $dto->phone,
            'description' => $dto->description,
        ]);
    }

    public function findById(int $id): ?Business
    {
        return Business::query()->find($id);
    }

    public function update(Business $business, UpdateBusinessDTO $dto): Business
    {
        $payload = array_filter([
            'name' => $dto->name,
            'owner_name' => $dto->ownerName,
            'phone' => $dto->phone,
            'description' => $dto->description,
        ], static fn (mixed $value): bool => $value !== null);

        $business->fill($payload);
        $business->save();

        return $business->refresh();
    }

    public function delete(Business $business): void
    {
        $business->delete();
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        return Business::query()
            ->orderByDesc('id')
            ->paginate(perPage: $perPage, page: $page);
    }
}
