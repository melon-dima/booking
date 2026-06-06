<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Src\Modules\User\Jobs\RebuildUserAnalyticsJob;
use Tests\TestCase;

class UserModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_created_via_module_endpoint(): void
    {
        Queue::fake();

        $response = $this->postJson('/api/users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('email', 'john@example.com');

        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        Queue::assertPushed(RebuildUserAnalyticsJob::class);
    }

    public function test_user_can_be_updated_and_deleted(): void
    {
        Queue::fake();

        $userId = \App\Models\User::query()->create([
            'name' => 'Initial Name',
            'email' => 'initial@example.com',
            'password' => 'secret123',
        ])->id;

        $this->putJson('/api/users/'.$userId, [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ])->assertOk()
            ->assertJsonPath('name', 'Updated Name');

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);

        $this->deleteJson('/api/users/'.$userId)->assertNoContent();

        $this->assertDatabaseMissing('users', [
            'id' => $userId,
        ]);
    }
}
