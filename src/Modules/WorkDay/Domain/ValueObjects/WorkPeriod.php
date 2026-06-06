<?php

namespace Src\Modules\WorkDay\Domain\ValueObjects;

use Carbon\CarbonImmutable;
use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;

readonly class WorkPeriod
{
    private function __construct(
        private CarbonImmutable $start,
        private CarbonImmutable $end,
    ) {
    }

    public static function fromStrings(string $start, string $end): self
    {
        $startAt = CarbonImmutable::createFromFormat('H:i', $start);
        $endAt = CarbonImmutable::createFromFormat('H:i', $end);
        if (!$startAt || !$endAt) {
            throw new DomainRuleViolation('Work day time format must be H:i.');
        }

        if ($endAt->lessThanOrEqualTo($startAt)) {
            throw new DomainRuleViolation('End time must be after start time.');
        }

        return new self($startAt, $endAt);
    }

    public function start(): string
    {
        return $this->start->format('H:i');
    }

    public function end(): string
    {
        return $this->end->format('H:i');
    }
}
