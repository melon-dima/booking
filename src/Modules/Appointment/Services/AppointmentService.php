<?php

namespace Src\Modules\Appointment\Services;

use App\Models\Appointment;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Src\Modules\Appointment\DTO\CreateAppointmentDTO;
use Src\Modules\Appointment\DTO\UpdateAppointmentDTO;
use Src\Modules\Appointment\Domain\Services\AppointmentPolicy;
use Src\Modules\Appointment\Domain\ValueObjects\AppointmentSlot;
use Src\Modules\Appointment\Jobs\RebuildAppointmentAnalyticsJob;
use Src\Modules\Appointment\Repositories\AppointmentRepositoryInterface;

class AppointmentService
{
    private const CACHE_TTL_MINUTES = 30;

    public function __construct(
        private readonly AppointmentRepositoryInterface $repository,
        private readonly AppointmentPolicy $policy,
    ) {
    }

    public function create(CreateAppointmentDTO $dto): Appointment
    {
        $slot = AppointmentSlot::fromStrings($dto->appointmentDate, $dto->appointmentTime);
        $this->assertSlotAvailable($dto->specialistId, $slot);

        $appointment = $this->repository->create($dto);
        $this->forgetCaches($appointment->id);
        RebuildAppointmentAnalyticsJob::dispatch($appointment->id);

        return $this->cacheAppointment($appointment);
    }

    public function getById(int $id): ?Appointment
    {
        return $this->rememberAppointment($id);
    }

    public function update(int $id, UpdateAppointmentDTO $dto): ?Appointment
    {
        $appointment = $this->repository->findById($id);
        if (!$appointment) {
            return null;
        }

        $specialistId = $dto->specialistId ?? $appointment->specialist_id;
        $date = $dto->appointmentDate ?? $appointment->appointment_date->format('Y-m-d');
        $time = $dto->appointmentTime ?? substr((string) $appointment->appointment_time, 0, 5);
        $slot = AppointmentSlot::fromStrings($date, $time);
        $this->assertSlotAvailable($specialistId, $slot, $appointment->id);

        $updated = $this->repository->update($appointment, $dto);
        $this->forgetCaches($updated->id);
        RebuildAppointmentAnalyticsJob::dispatch($updated->id);

        return $this->cacheAppointment($updated);
    }

    public function delete(int $id): bool
    {
        $appointment = $this->repository->findById($id);
        if (!$appointment) {
            return false;
        }

        $this->repository->delete($appointment);
        $this->forgetCaches($id);

        return true;
    }

    public function paginate(int $page, int $perPage): LengthAwarePaginator
    {
        $key = 'appointments:list:'.$page.':'.$perPage;
        $cached = $this->rememberPage($key);
        if ($cached) {
            /** @var Collection<int, Appointment> $items */
            $items = Appointment::query()->whereIn('id', $cached['ids'])->get()->sortByDesc('id')->values();

            return new LengthAwarePaginator(
                items: $items,
                total: $cached['total'],
                perPage: $perPage,
                currentPage: $page,
            );
        }

        $paginator = $this->repository->paginate($page, $perPage);
        $this->cachePage($key, [
            'ids' => $paginator->getCollection()->pluck('id')->all(),
            'total' => $paginator->total(),
        ]);

        return $paginator;
    }

    private function assertSlotAvailable(int $specialistId, AppointmentSlot $slot, ?int $ignoreId = null): void
    {
        $query = Appointment::query()
            ->where('specialist_id', $specialistId)
            ->where('appointment_date', $slot->date())
            ->where('appointment_time', $slot->time());

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        $this->policy->assertSlotAvailable($query->exists(), $slot);
    }

    private function rememberAppointment(int $id): ?Appointment
    {
        try {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::store('redis')
                ->tags(['appointments', 'appointment:'.$id])
                ->remember('appointment:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeAppointment($this->repository->findById($id)));
        } catch (\Throwable) {
            /** @var array<string, mixed>|null $cached */
            $cached = Cache::remember('appointments:fallback:appointment:'.$id, now()->addMinutes(self::CACHE_TTL_MINUTES), fn () => $this->serializeAppointment($this->repository->findById($id)));
        }

        return $cached ? $this->hydrateAppointment($cached) : null;
    }

    /**
     * @return array{ids: array<int, int>, total: int}|null
     */
    private function rememberPage(string $key): ?array
    {
        try {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::store('redis')->tags(['appointments'])->get($key);
        } catch (\Throwable) {
            /** @var array{ids: array<int, int>, total: int}|null $cached */
            $cached = Cache::get('appointments:fallback:'.$key);
        }

        return $cached;
    }

    /**
     * @param array{ids: array<int, int>, total: int} $payload
     */
    private function cachePage(string $key, array $payload): void
    {
        try {
            Cache::store('redis')->tags(['appointments'])->put($key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('appointments:fallback:'.$key, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }
    }

    private function cacheAppointment(Appointment $appointment): Appointment
    {
        $payload = $this->serializeAppointment($appointment);
        try {
            Cache::store('redis')->tags(['appointments', 'appointment:'.$appointment->id])->put('appointment:'.$appointment->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        } catch (\Throwable) {
            Cache::put('appointments:fallback:appointment:'.$appointment->id, $payload, now()->addMinutes(self::CACHE_TTL_MINUTES));
        }

        return $appointment;
    }

    private function forgetCaches(int $id): void
    {
        try {
            Cache::store('redis')->tags(['appointments', 'appointment:'.$id])->flush();
        } catch (\Throwable) {
            Cache::forget('appointments:fallback:appointment:'.$id);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function serializeAppointment(?Appointment $appointment): ?array
    {
        if (!$appointment) {
            return null;
        }

        return [
            'id' => $appointment->id,
            'business_id' => $appointment->business_id,
            'specialist_id' => $appointment->specialist_id,
            'client_name' => $appointment->client_name,
            'client_phone' => $appointment->client_phone,
            'appointment_date' => $appointment->appointment_date?->format('Y-m-d'),
            'appointment_time' => $appointment->appointment_time,
            'status' => $appointment->status,
            'created_at' => $appointment->created_at?->toDateTimeString(),
            'updated_at' => $appointment->updated_at?->toDateTimeString(),
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function hydrateAppointment(array $payload): Appointment
    {
        $appointment = new Appointment();
        $appointment->setRawAttributes($payload, true);
        $appointment->exists = true;

        return $appointment;
    }
}
