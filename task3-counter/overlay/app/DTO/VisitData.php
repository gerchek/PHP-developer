<?php

namespace App\DTO;

use App\Enums\DeviceType;

final readonly class VisitData
{
    public function __construct(
        public string $ip,
        public ?string $city,
        public ?string $country,
        public DeviceType $deviceType,
        public string $browser,
        public string $os,
        public string $userAgent,
        public ?string $pageUrl,
        public ?string $referrer,
    ) {
    }
}
