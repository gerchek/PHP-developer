<?php

namespace App\Repositories;

use App\Models\Visit;
use Illuminate\Support\Collection;

class VisitStatsRepository
{
    public function hourlyUniques(int $hours = 24): Collection
    {
        return Visit::query()
            ->where('visited_at', '>=', now()->subHours($hours))
            ->selectRaw("strftime('%Y-%m-%d %H:00', visited_at) as hour, COUNT(DISTINCT ip) as uniques")
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
    }

    public function topCities(int $limit = 10): Collection
    {
        return Visit::query()
            ->selectRaw("COALESCE(NULLIF(city, ''), 'Unknown') as city, COUNT(*) as count")
            ->groupBy('city')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();
    }

    public function summary(): array
    {
        return [
            'total'      => Visit::count(),
            'unique_ips' => Visit::distinct('ip')->count('ip'),
            'last_24h'   => Visit::where('visited_at', '>=', now()->subDay())->count(),
            'by_device'  => Visit::query()
                ->selectRaw('device_type, COUNT(*) as count')
                ->groupBy('device_type')
                ->pluck('count', 'device_type')
                ->all(),
        ];
    }
}
