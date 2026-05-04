<?php

namespace App\Modules\AccessControl\Domain;

use App\Modules\Shared\Domain\DomainEvent;
use DateTimeImmutable;
use Illuminate\Support\Str;

class AccessGranted implements DomainEvent
{
    private string $id;
    private DateTimeImmutable $occurredOn;

    public function __construct(
        public readonly string $userId,
        public readonly string $gateId,
        public readonly DateTimeImmutable $timestamp
    ) {
        $this->id = Str::uuid()->toString();
        $this->occurredOn = new DateTimeImmutable();
    }

    public function eventId(): string
    {
        return $this->id;
    }

    public function occurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'gate_id' => $this->gateId,
            'timestamp' => $this->timestamp->format('Y-m-d H:i:s'),
        ];
    }
}
