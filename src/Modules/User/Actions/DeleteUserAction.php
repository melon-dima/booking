<?php

namespace Src\Modules\User\Actions;

use Src\Modules\User\Services\UserService;

class DeleteUserAction
{
    public function __construct(private readonly UserService $service)
    {
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
