<?php

namespace App\Modules\Engagement\Infrastructure\ExternalApi;

use App\Modules\Engagement\Domain\MotivationalQuote;
use App\Modules\Engagement\Domain\QuoteProvider;
use Illuminate\Support\Facades\Http;
use Exception;

class DummyJsonQuoteProvider implements QuoteProvider
{
    private const API_URL = 'https://dummyjson.com/quotes/random';

    public function getRandomQuote(): MotivationalQuote
    {
        try {
            $response = Http::timeout(5)->get(self::API_URL);

            if ($response->failed()) {
                throw new Exception("External API returned error: " . $response->status());
            }

            $data = $response->json();

            return new MotivationalQuote(
                text: $data['quote'] ?? 'Keep pushing forward!',
                author: $data['author'] ?? 'Unknown'
            );
        } catch (Exception $e) {
            // Log error or handle as per business rules
            // In this case, we throw so the queue can retry
            throw new Exception("Failed to fetch quote from API: " . $e->getMessage());
        }
    }
}
