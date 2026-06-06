<?php

namespace Src\Modules\WorkDay\Actions;

use App\Models\WorkDay;
use Illuminate\Pagination\LengthAwarePaginator;
use Src\Modules\WorkDay\Services\WorkDayService;
use Src\Modules\WorkDay\Validators\WorkDayValidator;

class WorkDayAction
{
    public function __construct(
        private readonly WorkDayValidator $validator,
        private readonly WorkDayService $service,
    ) {
    }

    public function create(array $payload): WorkDay
    {
        return $this->service->create($this->validator->validateCreate($payload));
    }

    public function update(int $id, array $payload): ?WorkDay
    {
        return $this->service->update($id, $this->validator->validateUpdate($payload));
    }

    public function getById(int $id): ?WorkDay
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
