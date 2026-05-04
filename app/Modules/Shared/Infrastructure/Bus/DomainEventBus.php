<?php

namespace App\Modules\Shared\Infrastructure\Bus;

use App\Modules\Shared\Domain\DomainEvent;
use App\Modules\Shared\Infrastructure\Outbox\OutboxMessage;
use Illuminate\Support\Facades\Event;

class DomainEventBus
{
    public function publish(DomainEvent ...$events): void
    {
        foreach ($events as $event) {
            OutboxMessage::create([
                'id' => $event->eventId(),
                'event_name' => get_class($event),
                'payload' => $event->toArray(),
            ]);

            // For this implementation, we will also fire the Laravel event 
            // so listeners can catch it asynchronously if the queue is configured.
            Event::dispatch($event);
        }
    }
}
