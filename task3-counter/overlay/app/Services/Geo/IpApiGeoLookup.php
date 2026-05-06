<?php

namespace App\Services\Geo;

use App\Contracts\GeoLookupContract;
use App\DTO\GeoData;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Http\Client\Factory as HttpFactory;
use Throwable;

class IpApiGeoLookup implements GeoLookupContract
{
    public function __construct(
        private readonly HttpFactory $http,
        private readonly CacheRepository $cache,
        private readonly string $endpoint,
    ) {
    }

    public function lookup(string $ip): GeoData
    {
        if ($this->isLocal($ip)) {
            return new GeoData(city: 'Local', country: null);
        }

        $cached = $this->cache->remember(
            "geo:$ip",
            now()->addDay(),
            fn () => $this->fetch($ip),
        );

        return new GeoData(
            city:    $cached['city']    ?? null,
            country: $cached['country'] ?? null,
        );
    }

    private function fetch(string $ip): array
    {
        try {
            $url = rtrim($this->endpoint, '/').'/'.$ip;
            $response = $this->http->timeout(3)->get($url, [
                'fields' => 'status,city,country',
            ]);
            $data = $response->json();

            if (is_array($data) && ($data['status'] ?? null) === 'success') {
                return [
                    'city'    => $data['city']    ?? null,
                    'country' => $data['country'] ?? null,
                ];
            }
        } catch (Throwable) {
        }

        return ['city' => null, 'country' => null];
    }

    private function isLocal(string $ip): bool
    {
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return true;
        }
        if (str_starts_with($ip, '10.') || str_starts_with($ip, '192.168.')) {
            return true;
        }
        return (bool) preg_match('/^172\.(1[6-9]|2[0-9]|3[01])\./', $ip);
    }
}
