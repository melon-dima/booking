<?php

namespace Src\Modules\Specialist\Services;

use App\Models\Specialist;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Src\Modules\Specialist\DTO\CreateSpecialistDTO;
use Src\Modules\Specialist\DTO\UpdateSpecialistDTO;
use Src\Modules\Specialist\Domain\ValueObjects\AppointmentInterval;
use Src\Modules\Specialist\Jobs\RebuildSpecialistAnalyticsJob;
use Src\Modules\Specialist\Repositories\SpecialistRepositoryInterface;

class SpecialistService
{
    private const CACHE_TTL_MINUTES = 30;

    public function __construct(private readonly SpecialistRepositoryInterface $repository)
    {
    }

    public function create(CreateSpecialistDTO $dto): Specialist
    {
        AppointmentInterval::fromMinutes($dto->appointmentIntervalMinutes);

        $specialist = $this->repository->create($dto);
        $this->forgetCaches($specialist->id);
        RebuildSpecialistAnalyticsJob::dispatch($specialist->id);

        return $this->cacheSpecialist($specialist);
    }

    public function getById(int $id): ?Specialist
    {
        return $this->rememberSpecialist($id);
    }

    public function update(int $id, UpdateSpecialistDTO $dto): ?Specialist
    {
        $specialist = $this->repository->findById($id);
        if (!$specialist) {
            return null;
        }

        if ($dto->appointmentIntervalMinutes !== null) {
            AppointmentInterval::fromMinutes($dto->appointmentIntervalMinutes);
        }

        $updated = $this->repository->update($specialist, $dto);
        $this->forgetCaches($updated->id);
        RebuildSpecialistAnalyticsJob::dispatch($updated->id);

        return $this->cacheSpecialist($updated);
    }

    public function delete(int $id): bool
    {
        $specialist = $this->repository->findById($id);
        if (!$specialist) {
            return false;
        }

        $this->repository->delete($specialist);
        $this->forgetCaches($id);

        return true;
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        $key = 'specialists:list:'.$page.':'.$perPage;
        $cached = $this->rememberPage($key);
        if ($cached) {
            /** @var Collection<int, Specialist> $items */
            $items = Specialist::query()->whereIn('id', $cached['ids'])->get()->sortByDesc('id')->values();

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

    private function rememberSpecialist(int $id): ?Specialist
    {
        try {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::store('redis')
                ->tags(['specialists', 'specialist:'.$id])
                ->remember('specialist:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeSpecialist($this->repository->findById($id)));
        } catch (\Throwable) {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::remember('specialists:fallback:specialist:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeSpecialist($this->repository->findById($id)));
        }

        return $cached ? $this->hydrateSpecialist($cached) : null;
    }

    /**
     * @return array{ids: array<int, int>, total: int}|null
     */
    private function rememberPage(string $key): ?array
    {
        try {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::store('redis')->tags(['specialists'])->get($key);
        } catch (\Throwable) {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::get('specialists:fallback:'.$key);
        }

        return $cached;
    }

    /**
     * @param array{ids: array<int, int>, total: int} $payload
     */
    private function cachePage(string $key, array $payload): void
    {
        try {
            Cache::store('redis')->tags(['specialists'])->put($key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('specialists:fallback:'.$key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }
    }

    private function cacheSpecialist(Specialist $specialist): Specialist
    {
        $payload = $this->serializeSpecialist($specialist);
        try {
            Cache::store('redis')->tags(['specialists', 'specialist:'.$specialist->id])->put('specialist:'.$specialist->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('specialists:fallback:specialist:'.$specialist->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }

        return $specialist;
    }

    private function forgetCaches(int $id): void
    {
        try {
            Cache::store('redis')->tags(['specialists', 'specialist:'.$id])->flush();
        } catch (\Throwable) {
            Cache::forget('specialists:fallback:specialist:'.$id);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function serializeSpecialist(?Specialist $specialist): ?array
    {
        if (!$specialist) {
            return null;
        }

        return [
            'id' => $specialist->id,
            'business_id' => $specialist->business_id,
            'name' => $specialist->name,
            'profession' => $specialist->profession,
            'appointment_interval_minutes' => $specialist->appointment_interval_minutes,
            'created_at' => $specialist->created_at?->toDateTimeString(),
            'updated_at' => $specialist->updated_at?->toDateTimeString(),
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function hydrateSpecialist(array $payload): Specialist
    {
        $specialist = new Specialist();
        $specialist->setRawAttributes($payload, true);
        $specialist->exists = true;

        return $specialist;
    }
}
