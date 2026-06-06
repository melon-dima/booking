<?php

namespace Src\Modules\Business\DTO;

readonly class UpdateBusinessDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $ownerName = null,
        public ?string $phone = null,
        public ?string $description = null,
    ) {
    }
}
