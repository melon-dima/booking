<?php

namespace App\Domain\Booking\Repositories;

use App\Domain\Booking\DTO\RegisterBusinessData;
use App\Models\Business;
use Illuminate\Support\Collection;

interface BusinessRepositoryInterface
{
    public function create(RegisterBusinessData $data): Business;

    public function allWithSpecialists(): Collection;

    public function findById(int $id): ?Business;
}
