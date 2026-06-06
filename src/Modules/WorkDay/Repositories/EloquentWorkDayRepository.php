<?php

namespace Src\Modules\WorkDay\Repositories;

use App\Models\WorkDay;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\WorkDay\DTO\CreateWorkDayDTO;
use Src\Modules\WorkDay\DTO\UpdateWorkDayDTO;

class EloquentWorkDayRepository implements WorkDayRepositoryInterface
{
    public function create(CreateWorkDayDTO $dto): WorkDay
    {
        return WorkDay::query()->create([
            'specialist_id' => $dto->specialistId,
            'day_of_week' => $dto->dayOfWeek,
            'start_time' => $dto->startTime,
            'end_time' => $dto->endTime,
            'is_active' => $dto->isActive,
        ]);
    }

    public function findById(int $id): ?WorkDay
    {
        return WorkDay::query()->find($id);
    }

    public function update(WorkDay $workDay, UpdateWorkDayDTO $dto): WorkDay
    {
        $payload = array_filter([
            'specialist_id' => $dto->specialistId,
            'day_of_week' => $dto->dayOfWeek,
            'start_time' => $dto->startTime,
            'end_time' => $dto->endTime,
            'is_active' => $dto->isActive,
        ], static fn (mixed $value): bool => $value !== null);

        $workDay->fill($payload);
        $workDay->save();

        return $workDay->refresh();
    }

    public function delete(WorkDay $workDay): void
    {
        $workDay->delete();
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        return WorkDay::query()->orderByDesc('id')->paginate(perPage: $perPage, page: $page);
    }
}
