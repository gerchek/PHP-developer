<?php

namespace App\Actions;

use App\DTO\VisitData;
use App\Models\Visit;

class RecordVisitAction
{
    public function execute(VisitData $data): Visit
    {
        return Visit::create([
            'ip'          => $data->ip,
            'city'        => $data->city,
            'country'     => $data->country,
            'device_type' => $data->deviceType->value,
            'browser'     => $data->browser,
            'os'          => $data->os,
            'user_agent'  => $data->userAgent,
            'page_url'    => $data->pageUrl,
            'referrer'    => $data->referrer,
            'visited_at'  => now(),
        ]);
    }
}
