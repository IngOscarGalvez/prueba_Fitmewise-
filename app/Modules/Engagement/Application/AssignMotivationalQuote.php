<?php

namespace App\Modules\Engagement\Application;

use App\Modules\AccessControl\Domain\AccessGranted;
use App\Modules\Engagement\Domain\QuoteProvider;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Exception;

class AssignMotivationalQuote implements ShouldQueue
{
    use InteractsWithQueue;

    // Retry settings for resilience
    public int $tries = 5;
    public int $backoff = 30; // 30 seconds wait between retries

    public function __construct(
        private QuoteProvider $quoteProvider
    ) {}

    /**
     * @throws Exception
     */
    public function handle(AccessGranted $event): void
    {
        // 1. Fetch quote from external API (ACL)
        // If this fails, it throws and Laravel will retry based on $tries
        $quote = $this->quoteProvider->getRandomQuote();

        // 2. Persist in Engagement domain data
        DB::table('user_quotes')->insert([
            'user_id' => $event->userId,
            'quote_text' => $quote->text,
            'quote_author' => $quote->author,
            'check_in_id' => $event->eventId(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Project to Read Model (CQRS)
        // This is a simple projection for the Dashboard
        DB::table('user_access_dashboard')->insert([
            'user_id' => $event->userId,
            'gate_id' => $event->gateId,
            'quote' => $quote->text,
            'author' => $quote->author,
            'accessed_at' => $event->timestamp->format('Y-m-d H:i:s'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
