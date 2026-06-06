<?php

namespace Src\Modules\User\Actions;

use App\Models\User;
use Src\Modules\User\Services\UserService;
use Src\Modules\User\Validators\UserValidator;

class UpdateUserAction
{
    public function __construct(
        private readonly UserValidator $validator,
        private readonly UserService $service,
    ) {
    }

    public function execute(int $id, array $payload): ?User
    {
        $dto = $this->validator->validateUpdate($payload, $id);

        return $this->service->update($id, $dto);
    }
}
