<?php

namespace App\Domain\Booking\DTO;

final readonly class RegisterBusinessData
{
    public function __construct(
        public string $name,
        public string $ownerName,
        public string $phone,
        public ?string $description,
    ) {
    }
}
