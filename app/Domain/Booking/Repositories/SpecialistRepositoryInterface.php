<?php

namespace App\Domain\Booking\Repositories;

use App\Domain\Booking\DTO\CreateSpecialistData;
use App\Models\Specialist;
use Illuminate\Support\Collection;

interface SpecialistRepositoryInterface
{
    public function create(CreateSpecialistData $data): Specialist;

    public function findById(int $id): ?Specialist;

    public function allWithBusinessAndSchedule(): Collection;
}
