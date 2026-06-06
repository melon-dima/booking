<?php

namespace Src\Modules\Specialist\Domain\ValueObjects;

use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;

readonly class AppointmentInterval
{
    private function __construct(private int $minutes)
    {
    }

    public static function fromMinutes(int $minutes): self
    {
        if ($minutes < 10 || $minutes > 240) {
            throw new DomainRuleViolation('Appointment interval must be between 10 and 240 minutes.');
        }

        return new self($minutes);
    }

    public function value(): int
    {
        return $this->minutes;
    }
}
