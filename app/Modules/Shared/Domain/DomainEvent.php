<?php

namespace App\Modules\Shared\Domain;

use DateTimeImmutable;

interface DomainEvent
{
    public function eventId(): string;
    public function occurredOn(): DateTimeImmutable;
    public function toArray(): array;
}
