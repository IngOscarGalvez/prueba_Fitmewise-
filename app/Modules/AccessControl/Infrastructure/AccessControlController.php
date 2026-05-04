<?php

namespace App\Modules\AccessControl\Infrastructure;

use App\Http\Controllers\Controller;
use App\Modules\AccessControl\Application\RecordCheckIn;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccessControlController extends Controller
{
    public function __construct(
        private RecordCheckIn $recordCheckIn
    ) {}

    public function checkIn(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|string',
            'gate_id' => 'required|string',
        ]);

        try {
            $this->recordCheckIn->execute(
                $request->input('user_id'),
                $request->input('gate_id')
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Check-in recorded successfully',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to record check-in',
                'debug' => $e->getMessage(),
            ], 500);
        }
    }
}
