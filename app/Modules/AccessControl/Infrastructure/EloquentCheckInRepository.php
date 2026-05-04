<?php

namespace App\Modules\AccessControl\Infrastructure;

use App\Modules\AccessControl\Domain\CheckInRepository;
use Illuminate\Support\Facades\DB;

class EloquentCheckInRepository implements CheckInRepository
{
    public function save(string $userId, string $gateId): void
    {
        DB::table('check_ins')->insert([
            'user_id' => $userId,
            'gate_id' => $gateId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
