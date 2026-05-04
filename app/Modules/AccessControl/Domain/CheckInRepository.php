<?php

namespace App\Modules\AccessControl\Domain;

interface CheckInRepository
{
    public function save(string $userId, string $gateId): void;
}
