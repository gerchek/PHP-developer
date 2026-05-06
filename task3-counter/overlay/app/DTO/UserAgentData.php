<?php

namespace App\DTO;

use App\Enums\DeviceType;

final readonly class UserAgentData
{
    public function __construct(
        public DeviceType $deviceType,
        public string $browser,
        public string $os,
    ) {
    }
}
