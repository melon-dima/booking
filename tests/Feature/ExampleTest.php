<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_page_returns_successful_response(): void
    {
        $user = User::query()->create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'secret123',
        ]);

        $this->actingAs($user)->get('/booking')
            ->assertStatus(200)
            ->assertSee('Запись для бьюти- и сервисных мастеров')
            ->assertSee('Зарегистрировать бизнес')
            ->assertSee('Запись клиента');
    }

    public function test_business_can_be_registered(): void
    {
        $user = User::query()->create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'secret123',
        ]);

        $this->actingAs($user)->post('/businesses', [
            'name' => 'Beauty Spot',
            'owner_name' => 'Anna',
            'phone' => '+79000000000',
            'description' => 'Маникюр и педикюр',
        ])->assertRedirect();

        $this->assertDatabaseHas('businesses', [
            'name' => 'Beauty Spot',
            'owner_name' => 'Anna',
        ]);
    }

    public function test_specialist_can_be_added(): void
    {
        $user = User::query()->create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'secret123',
        ]);

        $businessId = \App\Models\Business::query()->create([
            'name' => 'Hair House',
            'owner_name' => 'Dmitry',
            'phone' => '+79000000001',
            'description' => null,
        ])->id;

        $this->actingAs($user)->post('/specialists', [
            'business_id' => $businessId,
            'name' => 'Olga',
            'profession' => 'Парикмахер',
            'appointment_interval_minutes' => 30,
        ])->assertRedirect();

        $this->assertDatabaseHas('specialists', [
            'business_id' => $businessId,
            'name' => 'Olga',
            'profession' => 'Парикмахер',
            'appointment_interval_minutes' => 30,
        ]);
    }
}
