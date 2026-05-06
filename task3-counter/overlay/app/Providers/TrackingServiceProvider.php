<?php

namespace App\Providers;

use App\Contracts\GeoLookupContract;
use App\Contracts\UserAgentParserContract;
use App\Services\Geo\IpApiGeoLookup;
use App\Services\UserAgent\RegexUserAgentParser;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\ServiceProvider;

class TrackingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserAgentParserContract::class, RegexUserAgentParser::class);

        $this->app->bind(GeoLookupContract::class, function (Application $app) {
            return new IpApiGeoLookup(
                http:     $app->make(HttpFactory::class),
                cache:    $app->make(CacheRepository::class),
                endpoint: (string) config('tracker.geo_api_url'),
            );
        });
    }
}
