<?php

namespace Src\Modules\Business\Services;

use App\Models\Business;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Src\Modules\Business\DTO\CreateBusinessDTO;
use Src\Modules\Business\DTO\UpdateBusinessDTO;
use Src\Modules\Business\Domain\ValueObjects\BusinessPhone;
use Src\Modules\Business\Jobs\RebuildBusinessAnalyticsJob;
use Src\Modules\Business\Repositories\BusinessRepositoryInterface;

class BusinessService
{
    private const CACHE_TTL_MINUTES = 30;

    public function __construct(private readonly BusinessRepositoryInterface $repository)
    {
    }

    public function create(CreateBusinessDTO $dto): Business
    {
        BusinessPhone::fromString($dto->phone);

        $business = $this->repository->create($dto);
        $this->forgetCaches($business->id);
        RebuildBusinessAnalyticsJob::dispatch($business->id);

        return $this->cacheBusiness($business);
    }

    public function getById(int $id): ?Business
    {
        return $this->rememberBusiness($id);
    }

    public function update(int $id, UpdateBusinessDTO $dto): ?Business
    {
        $business = $this->repository->findById($id);
        if (!$business) {
            return null;
        }

        if ($dto->phone !== null) {
            BusinessPhone::fromString($dto->phone);
        }

        $updated = $this->repository->update($business, $dto);
        $this->forgetCaches($updated->id);
        RebuildBusinessAnalyticsJob::dispatch($updated->id);

        return $this->cacheBusiness($updated);
    }

    public function delete(int $id): bool
    {
        $business = $this->repository->findById($id);
        if (!$business) {
            return false;
        }

        $this->repository->delete($business);
        $this->forgetCaches($id);

        return true;
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        $key = 'businesses:list:'.$page.':'.$perPage;
        $cached = $this->rememberPage($key);
        if ($cached) {
            /** @var Collection<int, Business> $items */
            $items = Business::query()->whereIn('id', $cached['ids'])->get()->sortByDesc('id')->values();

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

    private function rememberBusiness(int $id): ?Business
    {
        try {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::store('redis')
                ->tags(['businesses', 'business:'.$id])
                ->remember('business:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeBusiness($this->repository->findById($id)));
        } catch (\Throwable) {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::remember('businesses:fallback:business:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeBusiness($this->repository->findById($id)));
        }

        return $cached ? $this->hydrateBusiness($cached) : null;
    }

    /**
     * @return array{ids: array<int, int>, total: int}|null
     */
    private function rememberPage(string $key): ?array
    {
        try {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::store('redis')->tags(['businesses'])->get($key);
        } catch (\Throwable) {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::get('businesses:fallback:'.$key);
        }

        return $cached;
    }

    /**
     * @param array{ids: array<int, int>, total: int} $payload
     */
    private function cachePage(string $key, array $payload): void
    {
        try {
            Cache::store('redis')->tags(['businesses'])->put($key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('businesses:fallback:'.$key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }
    }

    private function cacheBusiness(Business $business): Business
    {
        $payload = $this->serializeBusiness($business);
        try {
            Cache::store('redis')->tags(['businesses', 'business:'.$business->id])->put('business:'.$business->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('businesses:fallback:business:'.$business->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }

        return $business;
    }

    private function forgetCaches(int $id): void
    {
        try {
            Cache::store('redis')->tags(['businesses', 'business:'.$id])->flush();
        } catch (\Throwable) {
            Cache::forget('businesses:fallback:business:'.$id);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function serializeBusiness(?Business $business): ?array
    {
        if (!$business) {
            return null;
        }

        return [
            'id' => $business->id,
            'name' => $business->name,
            'owner_name' => $business->owner_name,
            'phone' => $business->phone,
            'description' => $business->description,
            'created_at' => $business->created_at?->toDateTimeString(),
            'updated_at' => $business->updated_at?->toDateTimeString(),
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function hydrateBusiness(array $payload): Business
    {
        $business = new Business();
        $business->setRawAttributes($payload, true);
        $business->exists = true;

        return $business;
    }
}
