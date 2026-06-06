<?php

namespace Src\Modules\Business\Domain\ValueObjects;

use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;

readonly class BusinessPhone
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $phone): self
    {
        $normalized = trim($phone);
        if ($normalized === '' || mb_strlen($normalized) > 40) {
            throw new DomainRuleViolation('Business phone is invalid.');
        }

        return new self($normalized);
    }

    public function value(): string
    {
        return $this->value;
    }
}
