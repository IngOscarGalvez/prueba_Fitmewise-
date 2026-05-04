<?php

namespace Tests\Feature\AccessControl;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckInFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_check_in_successfully(): void
    {
        // Arrange
        \Illuminate\Support\Facades\Event::fake();

        // Act
        $response = $this->postJson('/api/check-in', [
            'user_id' => 'user_test_01',
            'gate_id' => 'gate_test_01',
        ]);

        // Assert
        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'message' => 'Check-in recorded successfully',
            ]);

        $this->assertDatabaseHas('check_ins', [
            'user_id' => 'user_test_01',
            'gate_id' => 'gate_test_01',
        ]);

        $this->assertDatabaseHas('outbox_messages', [
            'event_name' => 'App\Modules\AccessControl\Domain\AccessGranted',
        ]);
    }

    public function test_check_in_fails_with_invalid_data(): void
    {
        // Act
        $response = $this->postJson('/api/check-in', [
            'user_id' => '', // Empty user_id
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['user_id', 'gate_id']);
    }
}
