<?php

namespace App\DTO;

final readonly class JokeData
{
    public function __construct(
        public int $externalId,
        public ?string $type,
        public string $setup,
        public string $punchline,
    ) {
    }
}
