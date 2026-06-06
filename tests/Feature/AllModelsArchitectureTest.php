<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Src\Modules\Appointment\Jobs\RebuildAppointmentAnalyticsJob;
use Src\Modules\Business\Jobs\RebuildBusinessAnalyticsJob;
use Src\Modules\Specialist\Jobs\RebuildSpecialistAnalyticsJob;
use Src\Modules\User\Jobs\RebuildUserAnalyticsJob;
use Src\Modules\WorkDay\Jobs\RebuildWorkDayAnalyticsJob;
use Tests\TestCase;

class AllModelsArchitectureTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_models_are_available_via_module_endpoints(): void
    {
        Queue::fake();

        $userResponse = $this->postJson('/api/users', [
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertCreated();

        $businessResponse = $this->postJson('/api/businesses', [
            'name' => 'Beauty Lab',
            'owner_name' => 'Anna Owner',
            'phone' => '+79000000010',
            'description' => 'Services',
        ])->assertCreated();

        $businessId = (int) $businessResponse->json('id');

        $specialistResponse = $this->postJson('/api/specialists', [
            'business_id' => $businessId,
            'name' => 'Olga',
            'profession' => 'Stylist',
            'appointment_interval_minutes' => 30,
        ])->assertCreated();

        $specialistId = (int) $specialistResponse->json('id');

        $workDayResponse = $this->postJson('/api/work-days', [
            'specialist_id' => $specialistId,
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '18:00',
            'is_active' => true,
        ])->assertCreated();

        $this->postJson('/api/appointments', [
            'business_id' => $businessId,
            'specialist_id' => $specialistId,
            'client_name' => 'Client',
            'client_phone' => '+79000000099',
            'appointment_date' => '2026-06-10',
            'appointment_time' => '10:00',
            'status' => 'booked',
        ])->assertCreated();

        $this->assertDatabaseHas('users', ['id' => (int) $userResponse->json('id')]);
        $this->assertDatabaseHas('businesses', ['id' => $businessId]);
        $this->assertDatabaseHas('specialists', ['id' => $specialistId]);
        $this->assertDatabaseHas('work_days', ['id' => (int) $workDayResponse->json('id')]);
        $this->assertDatabaseHas('appointments', ['specialist_id' => $specialistId, 'appointment_time' => '10:00']);

        Queue::assertPushed(RebuildUserAnalyticsJob::class);
        Queue::assertPushed(RebuildBusinessAnalyticsJob::class);
        Queue::assertPushed(RebuildSpecialistAnalyticsJob::class);
        Queue::assertPushed(RebuildWorkDayAnalyticsJob::class);
        Queue::assertPushed(RebuildAppointmentAnalyticsJob::class);
    }
}
