<?php

namespace App\DTO;

final readonly class GeoData
{
    public function __construct(
        public ?string $city,
        public ?string $country,
    ) {
    }

    public static function empty(): self
    {
        return new self(city: null, country: null);
    }
}
