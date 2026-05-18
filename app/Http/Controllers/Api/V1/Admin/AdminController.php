<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Filters\DashboardFilter;
use App\Http\Resources\DataResource;
use App\Services\AnalyticsService;

class AdminController extends Controller
{
    public function __construct(protected AnalyticsService $analyticsService)
    {
    }

    public function dashboard(DashboardFilter $filters)
    {
        $stats = $this->analyticsService->getDashboardStats($filters);

        return ApiResponse::success(
            message: 'Dashboard data retrieved successfully',
            data: [
                'stats' => new DataResource($stats),
            ]
        );
    }
}
