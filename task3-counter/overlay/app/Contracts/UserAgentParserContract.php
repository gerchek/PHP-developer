<?php

namespace App\Contracts;

use App\DTO\UserAgentData;

interface UserAgentParserContract
{
    public function parse(?string $userAgent): UserAgentData;
}
