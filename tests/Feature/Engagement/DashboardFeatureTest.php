<?php

namespace Tests\Feature\Engagement;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_dashboard_history(): void
    {
        // Arrange: Seed the read model
        DB::table('user_access_dashboard')->insert([
            'user_id' => 'user_dashboard_test',
            'gate_id' => 'gate_01',
            'quote' => 'Stay hungry, stay foolish',
            'author' => 'Steve Jobs',
            'accessed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Act
        $response = $this->getJson('/api/dashboard/user_dashboard_test');

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'user_id',
                'history' => [
                    '*' => [
                        'gate_id',
                        'quote',
                        'author',
                        'accessed_at',
                    ]
                ]
            ])
            ->assertJsonPath('history.0.quote', 'Stay hungry, stay foolish');
    }

    public function test_dashboard_returns_empty_history_for_new_user(): void
    {
        // Act
        $response = $this->getJson('/api/dashboard/unknown_user');

        // Assert
        $response->assertStatus(200)
            ->assertJsonCount(0, 'history');
    }
}
