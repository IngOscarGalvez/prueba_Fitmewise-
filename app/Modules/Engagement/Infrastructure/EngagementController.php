<?php

namespace App\Modules\Engagement\Infrastructure;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class EngagementController extends Controller
{
    /**
     * Dashboard: Historial de accesos combinado con frases (Read Model)
     * Optimizada para lecturas rápidas O(1)
     */
    public function dashboard(string $userId): JsonResponse
    {
        $records = DB::table('user_access_dashboard')
            ->where('user_id', $userId)
            ->orderBy('accessed_at', 'desc')
            ->get();

        return response()->json([
            'user_id' => $userId,
            'history' => $records,
        ]);
    }
}
