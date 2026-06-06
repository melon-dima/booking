<?php

namespace Src\Modules\User\Domain\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\User\DTO\CreateUserDTO;
use Src\Modules\User\DTO\UpdateUserDTO;

interface UserRepositoryInterface
{
    public function create(CreateUserDTO $dto): User;

    public function findById(int $id): ?User;

    public function update(User $user, UpdateUserDTO $dto): User;

    public function delete(User $user): void;

    public function paginate(int $page, int $perPage): LengthAwarePaginator;
}
