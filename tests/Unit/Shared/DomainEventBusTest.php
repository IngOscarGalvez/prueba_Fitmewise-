<?php

namespace Tests\Unit\Shared;

use App\Modules\Shared\Infrastructure\Bus\DomainEventBus;
use App\Modules\Shared\Infrastructure\Outbox\OutboxMessage;
use App\Modules\Shared\Domain\DomainEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use DateTimeImmutable;
use Tests\TestCase;

class DomainEventBusTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_records_event_in_outbox_and_dispatches_laravel_event(): void
    {
        // Arrange
        Event::fake();
        $bus = new DomainEventBus();
        
        $event = new class implements DomainEvent {
            public function eventId(): string { return 'event_123'; }
            public function occurredOn(): DateTimeImmutable { return new DateTimeImmutable(); }
            public function toArray(): array { return ['data' => 'test']; }
        };

        // Act
        $bus->publish($event);

        // Assert
        $this->assertDatabaseHas('outbox_messages', [
            'id' => 'event_123',
            'event_name' => get_class($event),
        ]);

        Event::assertDispatched(get_class($event));
    }
}
