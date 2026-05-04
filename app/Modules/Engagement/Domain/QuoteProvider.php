<?php

namespace App\Modules\Engagement\Domain;

interface QuoteProvider
{
    /**
     * @throws \Exception
     */
    public function getRandomQuote(): MotivationalQuote;
}
