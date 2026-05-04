<?php

use App\Modules\AccessControl\Infrastructure\AccessControlController;
use App\Modules\Engagement\Infrastructure\EngagementController;
use Illuminate\Support\Facades\Route;

Route::post('/check-in', [AccessControlController::class, 'checkIn']);
Route::get('/dashboard/{userId}', [EngagementController::class, 'dashboard']);
