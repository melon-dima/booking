<?php

namespace Src\Modules\User\Actions;

use App\Models\User;
use Src\Modules\User\Services\UserService;
use Src\Modules\User\Validators\UserValidator;

class CreateUserAction
{
    public function __construct(
        private readonly UserValidator $validator,
        private readonly UserService $service,
    ) {
    }

    public function execute(array $payload): User
    {
        $dto = $this->validator->validateCreate($payload);

        return $this->service->create($dto);
    }
}
