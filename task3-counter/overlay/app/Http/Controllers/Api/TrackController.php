<?php

namespace App\Http\Controllers\Api;

use App\Actions\RecordVisitAction;
use App\Contracts\GeoLookupContract;
use App\Contracts\UserAgentParserContract;
use App\DTO\VisitData;
use App\Enums\DeviceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisitRequest;
use Illuminate\Http\JsonResponse;

class TrackController extends Controller
{
    public function __construct(
        private readonly UserAgentParserContract $uaParser,
        private readonly GeoLookupContract $geo,
        private readonly RecordVisitAction $record,
    ) {
    }

    public function store(StoreVisitRequest $request): JsonResponse
    {
        $payload  = $request->validated();
        $ua       = (string) $request->userAgent();
        $serverIp = (string) $request->ip();

        $serverUa  = $this->uaParser->parse($ua);
        $serverGeo = empty($payload['client_city']) ? $this->geo->lookup($serverIp) : null;

        $deviceType = isset($payload['client_device'])
            ? DeviceType::fromUserInput($payload['client_device'])
            : $serverUa->deviceType;

        $this->record->execute(new VisitData(
            ip:         $payload['client_ip']      ?? $serverIp,
            city:       $payload['client_city']    ?? $serverGeo?->city,
            country:    $payload['client_country'] ?? $serverGeo?->country,
            deviceType: $deviceType,
            browser:    $payload['client_browser'] ?? $serverUa->browser,
            os:         $payload['client_os']      ?? $serverUa->os,
            userAgent:  $ua,
            pageUrl:    $payload['url']      ?? null,
            referrer:   $payload['referrer'] ?? null,
        ));

        return response()->json(['ok' => true], 201);
    }
}
