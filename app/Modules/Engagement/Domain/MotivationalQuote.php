<?php

namespace App\Modules\Engagement\Domain;

class MotivationalQuote
{
    public function __construct(
        public readonly string $text,
        public readonly string $author
    ) {}
}
