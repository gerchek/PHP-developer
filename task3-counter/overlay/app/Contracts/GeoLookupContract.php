<?php

namespace App\Contracts;

use App\DTO\GeoData;

interface GeoLookupContract
{
    public function lookup(string $ip): GeoData;
}
