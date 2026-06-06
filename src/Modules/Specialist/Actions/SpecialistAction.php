<?php

namespace Src\Modules\Specialist\Actions;

use App\Models\Specialist;
use Illuminate\Pagination\LengthAwarePaginator;
use Src\Modules\Specialist\Services\SpecialistService;
use Src\Modules\Specialist\Validators\SpecialistValidator;

class SpecialistAction
{
    public function __construct(
        private readonly SpecialistValidator $validator,
        private readonly SpecialistService $service,
    ) {
    }

    public function create(array $payload): Specialist
    {
        return $this->service->create($this->validator->validateCreate($payload));
    }

    public function update(int $id, array $payload): ?Specialist
    {
        return $this->service->update($id, $this->validator->validateUpdate($payload));
    }

    public function getById(int $id): ?Specialist
    {
        return $this->service->getById($id);
    }

    public function delete(int $id): bool
    {
        return $this->service->delete($id);
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        return $this->service->paginate($page, $perPage);
    }
}
