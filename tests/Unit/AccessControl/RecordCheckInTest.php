<?php

namespace Tests\Unit\AccessControl;

use App\Modules\AccessControl\Application\RecordCheckIn;
use App\Modules\AccessControl\Domain\AccessGranted;
use App\Modules\AccessControl\Domain\CheckInRepository;
use App\Modules\Shared\Infrastructure\Bus\DomainEventBus;
use Tests\TestCase;
use Mockery;

class RecordCheckInTest extends TestCase
{
    public function test_it_executes_check_in_and_publishes_event(): void
    {
        // Arrange
        $repository = Mockery::mock(CheckInRepository::class);
        $eventBus = Mockery::mock(DomainEventBus::class);

        $repository->shouldReceive('save')
            ->once()
            ->with('user_123', 'gate_01');

        $eventBus->shouldReceive('publish')
            ->once()
            ->with(Mockery::type(AccessGranted::class));

        $handler = new RecordCheckIn($repository, $eventBus);

        // Act
        $handler->execute('user_123', 'gate_01');

        // Assert
        $this->assertTrue(true); // Mockery will handle assertions
    }
}
