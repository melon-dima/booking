<?php

namespace Src\Modules\Business\Validators;

use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Src\Modules\Business\DTO\CreateBusinessDTO;
use Src\Modules\Business\DTO\UpdateBusinessDTO;

class BusinessValidator
{
    public function __construct(private readonly ValidationFactory $validationFactory)
    {
    }

    public function validateCreate(array $payload): CreateBusinessDTO
    {
        $data = $this->validationFactory->make($payload, [
            'name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        return new CreateBusinessDTO(
            name: $data['name'],
            ownerName: $data['owner_name'],
            phone: $data['phone'],
            description: $data['description'] ?? null,
        );
    }

    public function validateUpdate(array $payload): UpdateBusinessDTO
    {
        $data = $this->validationFactory->make($payload, [
            'name' => ['sometimes', 'string', 'max:255'],
            'owner_name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'string', 'max:40'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ])->validate();

        return new UpdateBusinessDTO(
            name: $data['name'] ?? null,
            ownerName: $data['owner_name'] ?? null,
            phone: $data['phone'] ?? null,
            description: $data['description'] ?? null,
        );
    }
}
