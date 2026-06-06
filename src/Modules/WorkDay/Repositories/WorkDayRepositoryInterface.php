<?php

namespace Src\Modules\WorkDay\Repositories;

use App\Models\WorkDay;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\WorkDay\DTO\CreateWorkDayDTO;
use Src\Modules\WorkDay\DTO\UpdateWorkDayDTO;

interface WorkDayRepositoryInterface
{
    public function create(CreateWorkDayDTO $dto): WorkDay;

    public function findById(int $id): ?WorkDay;

    public function update(WorkDay $workDay, UpdateWorkDayDTO $dto): WorkDay;

    public function delete(WorkDay $workDay): void;

    public function paginate(int $page, int $perPage): LengthAwarePaginator;
}
