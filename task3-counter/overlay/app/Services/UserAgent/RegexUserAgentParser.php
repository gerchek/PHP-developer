<?php

namespace App\Services\UserAgent;

use App\Contracts\UserAgentParserContract;
use App\DTO\UserAgentData;
use App\Enums\DeviceType;

class RegexUserAgentParser implements UserAgentParserContract
{
    public function parse(?string $userAgent): UserAgentData
    {
        $ua = (string) $userAgent;

        return new UserAgentData(
            deviceType: $this->deviceType($ua),
            browser:    $this->browser($ua),
            os:         $this->os($ua),
        );
    }

    private function deviceType(string $ua): DeviceType
    {
        if ($ua === '') return DeviceType::Unknown;
        if (preg_match('/bot|crawler|spider|slurp|googlebot|bingbot|yandex/i', $ua)) return DeviceType::Bot;
        if (preg_match('/iPad|Tablet/i', $ua)) return DeviceType::Tablet;
        if (preg_match('/Mobile|Android|iPhone|iPod/i', $ua)) return DeviceType::Mobile;
        return DeviceType::Desktop;
    }

    private function browser(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Edg(e|A|iOS)?\//i', $ua) => 'Edge',
            (bool) preg_match('/OPR\/|Opera/i',     $ua) => 'Opera',
            (bool) preg_match('/YaBrowser/i',       $ua) => 'Yandex',
            (bool) preg_match('/Firefox\//i',       $ua) => 'Firefox',
            (bool) preg_match('/Chrome\//i',        $ua) => 'Chrome',
            (bool) preg_match('/Safari\//i',        $ua) => 'Safari',
            default                                      => 'Other',
        };
    }

    private function os(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/Windows NT/i',           $ua) => 'Windows',
            (bool) preg_match('/iPhone|iPad|iPod|iOS/i', $ua) => 'iOS',
            (bool) preg_match('/Android/i',              $ua) => 'Android',
            (bool) preg_match('/Mac OS X|Macintosh/i',   $ua) => 'macOS',
            (bool) preg_match('/Linux/i',                $ua) => 'Linux',
            default                                           => 'Other',
        };
    }
}
