<?php

namespace App\Enums;

enum DeviceType: string
{
    case Desktop = 'desktop';
    case Mobile  = 'mobile';
    case Tablet  = 'tablet';
    case Bot     = 'bot';
    case Unknown = 'unknown';

    public static function fromUserInput(?string $value): self
    {
        return self::tryFrom((string) $value) ?? self::Unknown;
    }
}
