<?php

namespace Src\Modules\Appointment\Domain\Services;

use Src\Modules\Appointment\Domain\ValueObjects\AppointmentSlot;
use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;

class AppointmentPolicy
{
    public function assertSlotAvailable(bool $alreadyBooked, AppointmentSlot $slot): void
    {
        if ($alreadyBooked) {
            throw new DomainRuleViolation(
                'Appointment slot '.$slot->date().' '.$slot->time().' is already occupied.',
            );
        }
    }
}
