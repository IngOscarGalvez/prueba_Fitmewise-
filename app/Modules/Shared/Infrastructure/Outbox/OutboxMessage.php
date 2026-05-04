<?php

namespace App\Modules\Shared\Infrastructure\Outbox;

use Illuminate\Database\Eloquent\Model;

class OutboxMessage extends Model
{
    protected $table = 'outbox_messages';
    
    protected $fillable = [
        'id',
        'event_name',
        'payload',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];
}
