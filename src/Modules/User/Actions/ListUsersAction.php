<?php

namespace Src\Modules\User\Actions;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Modules\User\Services\UserService;

class ListUsersAction
{
    public function __construct(private readonly UserService $service)
    {
    }

    public function execute(int $page, int $perPage): LengthAwarePaginator
    {
        return $this->service->paginate($page, $perPage);
    }
}
