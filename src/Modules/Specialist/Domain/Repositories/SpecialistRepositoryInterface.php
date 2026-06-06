<?php

namespace Src\Modules\Specialist\Domain\Repositories;

use App\Models\Specialist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\Specialist\DTO\CreateSpecialistDTO;
use Src\Modules\Specialist\DTO\UpdateSpecialistDTO;

interface SpecialistRepositoryInterface
{
    public function create(CreateSpecialistDTO $dto): Specialist;

    public function findById(int $id): ?Specialist;

    public function update(Specialist $specialist, UpdateSpecialistDTO $dto): Specialist;

    public function delete(Specialist $specialist): void;

    public function paginate(int $page, int $perPage): LengthAwarePaginator;
}
