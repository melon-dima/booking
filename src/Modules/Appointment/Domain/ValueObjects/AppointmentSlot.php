<?php

namespace Src\Modules\Appointment\Domain\ValueObjects;

use Carbon\CarbonImmutable;
use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;

readonly class AppointmentSlot
{
    private function __construct(
        private CarbonImmutable $date,
        private CarbonImmutable $time,
    ) {
    }

    public static function fromStrings(string $date, string $time): self
    {
        $dateAt = CarbonImmutable::createFromFormat('Y-m-d', $date);
        $timeAt = CarbonImmutable::createFromFormat('H:i', $time);
        if (!$dateAt || !$timeAt) {
            throw new DomainRuleViolation('Appointment date/time format is invalid.');
        }

        return new self($dateAt, $timeAt);
    }

    public function date(): string
    {
        return $this->date->format('Y-m-d');
    }

    public function time(): string
    {
        return $this->time->format('H:i');
    }
}
