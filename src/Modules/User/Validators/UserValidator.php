<?php

namespace Src\Modules\User\Validators;

use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Src\Modules\User\DTO\CreateUserDTO;
use Src\Modules\User\DTO\UpdateUserDTO;

class UserValidator
{
    public function __construct(private readonly ValidationFactory $validationFactory)
    {
    }

    public function validateCreate(array $input): CreateUserDTO
    {
        $data = $this->validationFactory->make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ])->validate();

        return new CreateUserDTO(
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
        );
    }

    public function validateUpdate(array $input, int $userId): UpdateUserDTO
    {
        $data = $this->validationFactory->make($input, [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email:rfc,dns', 'max:255', 'unique:users,email,'.$userId],
            'password' => ['sometimes', 'string', 'min:8', 'confirmed'],
        ])->validate();

        return new UpdateUserDTO(
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            password: $data['password'] ?? null,
        );
    }
}
