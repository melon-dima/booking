<?php

namespace Src\Modules\Business\DTO;

readonly class CreateBusinessDTO
{
    public function __construct(
        public string $name,
        public string $ownerName,
        public string $phone,
        public ?string $description,
    ) {
    }
}
