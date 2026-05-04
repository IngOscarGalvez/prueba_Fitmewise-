<?php

namespace App\Modules\AccessControl\Application;

use App\Modules\AccessControl\Domain\AccessGranted;
use App\Modules\AccessControl\Domain\CheckInRepository;
use App\Modules\Shared\Infrastructure\Bus\DomainEventBus;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class RecordCheckIn
{
    public function __construct(
        private CheckInRepository $repository,
        private DomainEventBus $eventBus
    ) {}

    public function execute(string $userId, string $gateId): void
    {
        // Absolute priority: Synchronous transaction
        DB::transaction(function () use ($userId, $gateId) {
            // 1. Persist the check-in
            $this->repository->save($userId, $gateId);

            // 2. Prepare the event
            $event = new AccessGranted(
                $userId,
                $gateId,
                new DateTimeImmutable()
            );

            // 3. Record in Outbox (via event bus)
            // This happens inside the same transaction
            $this->eventBus->publish($event);
        });
    }
}
