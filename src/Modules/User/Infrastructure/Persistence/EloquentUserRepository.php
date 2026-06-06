<?php

namespace Src\Modules\User\Infrastructure\Persistence;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\User\Domain\Repositories\UserRepositoryInterface;
use Src\Modules\User\DTO\CreateUserDTO;
use Src\Modules\User\DTO\UpdateUserDTO;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function create(CreateUserDTO $dto): User
    {
        return User::query()->create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password,
        ]);
    }

    public function findById(int $id): ?User
    {
        return User::query()->find($id);
    }

    public function update(User $user, UpdateUserDTO $dto): User
    {
        $payload = array_filter([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password,
        ], static fn (mixed $value): bool => $value !== null);

        $user->fill($payload);
        $user->save();

        return $user->refresh();
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        return User::query()
            ->orderByDesc('id')
            ->paginate(perPage: $perPage, page: $page);
    }
}
