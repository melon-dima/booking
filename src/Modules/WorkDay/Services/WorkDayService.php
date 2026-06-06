<?php

namespace Src\Modules\WorkDay\Services;

use App\Models\WorkDay;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Src\Modules\WorkDay\DTO\CreateWorkDayDTO;
use Src\Modules\WorkDay\DTO\UpdateWorkDayDTO;
use Src\Modules\WorkDay\Jobs\RebuildWorkDayAnalyticsJob;
use Src\Modules\WorkDay\Repositories\WorkDayRepositoryInterface;

class WorkDayService
{
    private const CACHE_TTL_MINUTES = 30;

    public function __construct(private readonly WorkDayRepositoryInterface $repository)
    {
    }

    public function create(CreateWorkDayDTO $dto): WorkDay
    {
        if ($dto->endTime <= $dto->startTime) {
            throw new \InvalidArgumentException('End time must be after start time.');
        }

        $workDay = $this->repository->create($dto);
        $this->forgetCaches($workDay->id);
        RebuildWorkDayAnalyticsJob::dispatch($workDay->id);

        return $this->cacheWorkDay($workDay);
    }

    public function getById(int $id): ?WorkDay
    {
        return $this->rememberWorkDay($id);
    }

    public function update(int $id, UpdateWorkDayDTO $dto): ?WorkDay
    {
        $workDay = $this->repository->findById($id);
        if (!$workDay) {
            return null;
        }

        $startTime = $dto->startTime ?? $workDay->start_time;
        $endTime = $dto->endTime ?? $workDay->end_time;
        if ($endTime <= $startTime) {
            throw new \InvalidArgumentException('End time must be after start time.');
        }

        $updated = $this->repository->update($workDay, $dto);
        $this->forgetCaches($updated->id);
        RebuildWorkDayAnalyticsJob::dispatch($updated->id);

        return $this->cacheWorkDay($updated);
    }

    public function delete(int $id): bool
    {
        $workDay = $this->repository->findById($id);
        if (!$workDay) {
            return false;
        }

        $this->repository->delete($workDay);
        $this->forgetCaches($id);

        return true;
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        $key = 'work-days:list:'.$page.':'.$perPage;
        $cached = $this->rememberPage($key);
        if ($cached) {
            /** @var Collection<int, WorkDay> $items */
            $items = WorkDay::query()->whereIn('id', $cached['ids'])->get()->sortByDesc('id')->values();

            return new LengthAwarePaginator(
                items: $items,
                total: $cached['total'],
                perPage: $perPage,
                currentPage: $page,
            );
        }

        $paginator = $this->repository->paginate($page, $perPage);
        $this->cachePage($key, [
            'ids' => $paginator->getCollection()->pluck('id')->all(),
            'total' => $paginator->total(),
        ]);

        return $paginator;
    }

    private function rememberWorkDay(int $id): ?WorkDay
    {
        try {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::store('redis')
                ->tags(['work-days', 'work-day:'.$id])
                ->remember('work-day:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeWorkDay($this->repository->findById($id)));
        } catch (\Throwable) {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::remember('work-days:fallback:work-day:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeWorkDay($this->repository->findById($id)));
        }

        return $cached ? $this->hydrateWorkDay($cached) : null;
    }

    /**
     * @return array{ids: array<int, int>, total: int}|null
     */
    private function rememberPage(string $key): ?array
    {
        try {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::store('redis')->tags(['work-days'])->get($key);
        } catch (\Throwable) {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::get('work-days:fallback:'.$key);
        }

        return $cached;
    }

    /**
     * @param array{ids: array<int, int>, total: int} $payload
     */
    private function cachePage(string $key, array $payload): void
    {
        try {
            Cache::store('redis')->tags(['work-days'])->put($key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('work-days:fallback:'.$key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }
    }

    private function cacheWorkDay(WorkDay $workDay): WorkDay
    {
        $payload = $this->serializeWorkDay($workDay);
        try {
            Cache::store('redis')->tags(['work-days', 'work-day:'.$workDay->id])->put('work-day:'.$workDay->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('work-days:fallback:work-day:'.$workDay->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }

        return $workDay;
    }

    private function forgetCaches(int $id): void
    {
        try {
            Cache::store('redis')->tags(['work-days', 'work-day:'.$id])->flush();
        } catch (\Throwable) {
            Cache::forget('work-days:fallback:work-day:'.$id);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function serializeWorkDay(?WorkDay $workDay): ?array
    {
        if (!$workDay) {
            return null;
        }

        return [
            'id' => $workDay->id,
            'specialist_id' => $workDay->specialist_id,
            'day_of_week' => $workDay->day_of_week,
            'start_time' => $workDay->start_time,
            'end_time' => $workDay->end_time,
            'is_active' => $workDay->is_active,
            'created_at' => $workDay->created_at?->toDateTimeString(),
            'updated_at' => $workDay->updated_at?->toDateTimeString(),
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function hydrateWorkDay(array $payload): WorkDay
    {
        $workDay = new WorkDay();
        $workDay->setRawAttributes($payload, true);
        $workDay->exists = true;

        return $workDay;
    }
}
