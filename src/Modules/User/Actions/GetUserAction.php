<?php

namespace Src\Modules\User\Actions;

use App\Models\User;
use Src\Modules\User\Services\UserService;

class GetUserAction
{
    public function __construct(private readonly UserService $service)
    {
    }

    public function execute(int $id): ?User
    {
        return $this->service->getById($id);
    }
}
