<?php

namespace Src\Modules\User\Domain\ValueObjects;

use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;

readonly class UserEmail
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $email): self
    {
        $normalized = mb_strtolower(trim($email));
        if (!filter_var($normalized, FILTER_VALIDATE_EMAIL)) {
            throw new DomainRuleViolation('User email is invalid.');
        }

        return new self($normalized);
    }

    public function value(): string
    {
        return $this->value;
    }
}
