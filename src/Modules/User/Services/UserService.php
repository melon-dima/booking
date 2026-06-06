<?php

namespace Src\Modules\User\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Src\Modules\User\DTO\CreateUserDTO;
use Src\Modules\User\DTO\UpdateUserDTO;
use Src\Modules\User\Domain\ValueObjects\UserEmail;
use Src\Modules\User\Jobs\RebuildUserAnalyticsJob;
use Src\Modules\User\Repositories\UserRepositoryInterface;

class UserService
{
    private const CACHE_TTL_MINUTES = 30;

    public function __construct(private readonly UserRepositoryInterface $users)
    {
    }

    public function create(CreateUserDTO $dto): User
    {
        UserEmail::fromString($dto->email);

        $user = $this->users->create($dto);
        $this->forgetUserCaches($user->id);

        RebuildUserAnalyticsJob::dispatch($user->id);

        return $this->cacheUser($user);
    }

    public function getById(int $id): ?User
    {
        return $this->rememberUser($id);
    }

    public function update(int $id, UpdateUserDTO $dto): ?User
    {
        $user = $this->users->findById($id);
        if (!$user) {
            return null;
        }

        if ($dto->email !== null) {
            UserEmail::fromString($dto->email);
        }

        $updated = $this->users->update($user, $dto);
        $this->forgetUserCaches($updated->id);

        RebuildUserAnalyticsJob::dispatch($updated->id);

        return $this->cacheUser($updated);
    }

    public function delete(int $id): bool
    {
        $user = $this->users->findById($id);
        if (!$user) {
            return false;
        }

        $this->users->delete($user);
        $this->forgetUserCaches($id);

        return true;
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        $key = 'users:list:'.$page.':'.$perPage;
        $cachedPage = $this->rememberUsersPage($key, $page, $perPage);
        if ($cachedPage) {
            /** @var Collection<int, User> $users */
            $users = User::query()
                ->whereIn('id', $cachedPage['ids'])
                ->get()
                ->sortByDesc('id')
                ->values();

            return new LengthAwarePaginator(
                items: $users,
                total: $cachedPage['total'],
                perPage: $perPage,
                currentPage: $page,
            );
        }

        $paginator = $this->users->paginate($page, $perPage);
        $ids = $paginator->getCollection()->pluck('id')->all();

        $this->cacheUsersPage($key, [
            'ids' => $ids,
            'total' => $paginator->total(),
        ]);

        return $paginator;
    }

    private function rememberUser(int $id): ?User
    {
        try {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::store('redis')
                ->tags(['users', 'user:'.$id])
                ->remember('user:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeUser($this->users->findById($id)));
        } catch (\Throwable) {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::remember('users:fallback:user:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeUser($this->users->findById($id)));
        }

        return $cached ? $this->hydrateUser($cached) : null;
    }

    /**
     * @return array{ids: array<int, int>, total: int}|null
     */
    private function rememberUsersPage(string $key, int $page, int $perPage): ?array
    {
        try {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::store('redis')
                ->tags(['users'])
                ->get($key);
        } catch (\Throwable) {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::get('users:fallback:'.$key);
        }

        if (!$cached || !array_key_exists('ids', $cached) || !array_key_exists('total', $cached)) {
            return null;
        }

        if ($cached['ids'] === [] && $cached['total'] > 0) {
            return null;
        }

        if ($cached['total'] < 0 || $page < 1 || $perPage < 1) {
            return null;
        }

        return $cached;
    }

    private function cacheUser(User $user): User
    {
        $payload = $this->serializeUser($user);

        try {
            Cache::store('redis')
                ->tags(['users', 'user:'.$user->id])
                ->put('user:'.$user->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('users:fallback:user:'.$user->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }

        return $user;
    }

    private function forgetUserCaches(int $userId): void
    {
        try {
            Cache::store('redis')->tags(['users', 'user:'.$userId])->flush();
        } catch (\Throwable) {
            Cache::forget('users:fallback:user:'.$userId);
        }
    }

    /**
     * @param array{ids: array<int, int>, total: int} $payload
     */
    private function cacheUsersPage(string $key, array $payload): void
    {
        try {
            Cache::store('redis')
                ->tags(['users'])
                ->put($key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('users:fallback:'.$key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function serializeUser(?User $user): ?array
    {
        if (!$user) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at?->toDateTimeString(),
            'created_at' => $user->created_at?->toDateTimeString(),
            'updated_at' => $user->updated_at?->toDateTimeString(),
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function hydrateUser(array $payload): User
    {
        $user = new User();
        $user->setRawAttributes($payload, true);
        $user->exists = true;

        return $user;
    }
}
