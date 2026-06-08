<?php

namespace App\Application\Booking;

use App\Domain\Booking\DTO\CreateAppointmentData;
use App\Domain\Booking\DTO\CreateSpecialistData;
use App\Domain\Booking\DTO\RegisterBusinessData;
use App\Domain\Booking\DTO\WorkDayData;
use App\Domain\Booking\Exceptions\BookingDomainException;
use App\Domain\Booking\Repositories\AppointmentRepositoryInterface;
use App\Domain\Booking\Repositories\BusinessRepositoryInterface;
use App\Domain\Booking\Repositories\SpecialistRepositoryInterface;
use App\Domain\Booking\Repositories\WorkDayRepositoryInterface;
use App\Models\Appointment;
use App\Models\Business;
use App\Models\Specialist;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class BookingService
{
    public function __construct(
        private readonly BusinessRepositoryInterface $businessRepository,
        private readonly SpecialistRepositoryInterface $specialistRepository,
        private readonly WorkDayRepositoryInterface $workDayRepository,
        private readonly AppointmentRepositoryInterface $appointmentRepository,
    ) {
    }

    public function registerBusiness(RegisterBusinessData $data): Business
    {
        return $this->businessRepository->create($data);
    }

    public function addSpecialist(CreateSpecialistData $data): Specialist
    {
        $business = $this->businessRepository->findById($data->businessId);
        if (!$business) {
            throw new BookingDomainException('Бизнес не найден.');
        }

        return $this->specialistRepository->create($data);
    }

    /**
     * @param array<int, WorkDayData> $days
     */
    public function saveSpecialistSchedule(int $specialistId, array $days): void
    {
        $specialist = $this->specialistRepository->findById($specialistId);
        if (!$specialist) {
            throw new BookingDomainException('Специалист не найден.');
        }

        foreach ($days as $day) {
            if (!$day->isActive) {
                continue;
            }

            if ($day->endTime <= $day->startTime) {
                throw new BookingDomainException('Конец рабочего времени должен быть позже начала.');
            }
        }

        $this->workDayRepository->saveForSpecialist($specialistId, $days);
    }

    public function bookAppointment(CreateAppointmentData $data): Appointment
    {
        $specialist = $this->specialistRepository->findById($data->specialistId);
        if (!$specialist) {
            throw new BookingDomainException('Специалист не найден.');
        }

        $date = CarbonImmutable::createFromFormat('Y-m-d', $data->appointmentDate);
        if (!$date) {
            throw new BookingDomainException('Некорректная дата записи.');
        }

        $availableSlots = $this->availableSlotsForDate($specialist, $date);
        if (!in_array($data->appointmentTime, $availableSlots, true)) {
            throw new BookingDomainException('Слот недоступен для записи.');
        }

        if ($this->appointmentRepository->existsAtSlot($specialist->id, $date, $data->appointmentTime)) {
            throw new BookingDomainException('Этот слот уже занят. Выберите другое время.');
        }

        return $this->appointmentRepository->create($specialist->business_id, $data);
    }

    public function availableSlotsForDate(Specialist $specialist, CarbonImmutable $date): array
    {
        $weekDay = ((int) $date->format('N')) - 1;
        $workDay = $this->workDayRepository->forSpecialistByWeekDay($specialist->id, $weekDay, $date);

        if (!$workDay) {
            return [];
        }

        $interval = max(10, $specialist->appointment_interval_minutes);
        $start = CarbonImmutable::createFromFormat('Y-m-d H:i:s', $date->format('Y-m-d') . ' ' . $workDay->start_time);
        $end = CarbonImmutable::createFromFormat('Y-m-d H:i:s', $date->format('Y-m-d') . ' ' . $workDay->end_time);

        if (!$start || !$end || $end->lte($start)) {
            return [];
        }

        $bookedTimes = $this->appointmentRepository
            ->timesForSpecialistAndDate($specialist->id, $date)
            ->map(fn (string $time): string => substr($time, 0, 5))
            ->all();

        $slots = [];
        for ($cursor = $start; $cursor->lt($end); $cursor = $cursor->addMinutes($interval)) {
            $slot = $cursor->format('H:i');
            if (!in_array($slot, $bookedTimes, true)) {
                $slots[] = $slot;
            }
        }

        return $slots;
    }

    public function businessesWithSpecialists(): Collection
    {
        return $this->businessRepository->allWithSpecialists();
    }

    public function specialistsWithBusinessAndSchedule(): Collection
    {
        return $this->specialistRepository->allWithBusinessAndSchedule();
    }
}
