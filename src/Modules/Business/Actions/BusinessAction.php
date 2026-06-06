<?php

namespace Src\Modules\Business\Actions;

use App\Models\Business;
use Illuminate\Pagination\LengthAwarePaginator;
use Src\Modules\Business\Services\BusinessService;
use Src\Modules\Business\Validators\BusinessValidator;

class BusinessAction
{
    public function __construct(
        private readonly BusinessValidator $validator,
        private readonly BusinessService $service,
    ) {
    }

    public function create(array $payload): Business
    {
        return $this->service->create($this->validator->validateCreate($payload));
    }

    public function update(int $id, array $payload): ?Business
    {
        return $this->service->update($id, $this->validator->validateUpdate($payload));
    }

    public function getById(int $id): ?Business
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
