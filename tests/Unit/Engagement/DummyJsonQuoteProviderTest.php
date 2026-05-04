<?php

namespace Tests\Unit\Engagement;

use App\Modules\Engagement\Infrastructure\ExternalApi\DummyJsonQuoteProvider;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
use Exception;

class DummyJsonQuoteProviderTest extends TestCase
{
    public function test_it_returns_a_motivational_quote_on_success(): void
    {
        // Arrange
        Http::fake([
            'dummyjson.com/quotes/random' => Http::response([
                'quote' => 'Test quote',
                'author' => 'Test author'
            ], 200)
        ]);

        $provider = new DummyJsonQuoteProvider();

        // Act
        $quote = $provider->getRandomQuote();

        // Assert
        $this->assertEquals('Test quote', $quote->text);
        $this->assertEquals('Test author', $quote->author);
    }

    public function test_it_throws_exception_on_api_failure(): void
    {
        // Arrange
        Http::fake([
            'dummyjson.com/quotes/random' => Http::response([], 500)
        ]);

        $provider = new DummyJsonQuoteProvider();

        // Assert
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('External API returned error: 500');

        // Act
        $provider->getRandomQuote();
    }

    public function test_it_throws_exception_on_timeout(): void
    {
        // Arrange
        Http::fake([
            'dummyjson.com/quotes/random' => function () {
                throw new \Illuminate\Http\Client\ConnectionException('Connection timed out');
            }
        ]);

        $provider = new DummyJsonQuoteProvider();

        // Assert
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Failed to fetch quote from API');

        // Act
        $provider->getRandomQuote();
    }
}
