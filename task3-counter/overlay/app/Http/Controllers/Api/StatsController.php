<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\VisitStatsRepository;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function __construct(
        private readonly VisitStatsRepository $repository,
    ) {
    }

    public function hourly(): JsonResponse
    {
        return response()->json($this->repository->hourlyUniques());
    }

    public function cities(): JsonResponse
    {
        return response()->json($this->repository->topCities());
    }

    public function summary(): JsonResponse
    {
        return response()->json($this->repository->summary());
    }
}
