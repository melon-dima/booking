<?php

namespace Src\Modules\Business\Domain\Repositories;

use App\Models\Business;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\Business\DTO\CreateBusinessDTO;
use Src\Modules\Business\DTO\UpdateBusinessDTO;

interface BusinessRepositoryInterface
{
    public function create(CreateBusinessDTO $dto): Business;

    public function findById(int $id): ?Business;

    public function update(Business $business, UpdateBusinessDTO $dto): Business;

    public function delete(Business $business): void;

    public function paginate(int $page, int $perPage): LengthAwarePaginator;
}
