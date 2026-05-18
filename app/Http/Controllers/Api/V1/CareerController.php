<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CareerResource;
use App\Services\Career\CareerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function __construct(private readonly CareerService $careerService)
    {
    }

    /** GET /api/v1/careers — public */
    public function index(Request $request): JsonResponse
    {
        $careers = $this->careerService->paginate($request);
        return ApiResponse::success(CareerResource::collection($careers), 'Careers fetched');
    }

    /** GET /api/v1/careers/{slug} — public */
    public function show(string $slug): JsonResponse
    {
        $career = $this->careerService->findBySlug($slug);
        return ApiResponse::success(new CareerResource($career));
    }

    /** GET /api/v1/careers/matches — auth */
    public function myMatches(Request $request): JsonResponse
    {
        $matches = $this->careerService->getMyMatches($request->user());

        $data = $matches->map(fn($m) => [
            'rank' => $m->rank,
            'match_percentage' => $m->match_percentage,
            'matching_dimensions' => $m->matching_dimensions,
            'career' => $m->career ? new CareerResource($m->career) : null,
        ]);

        return ApiResponse::success($data, 'Career matches fetched');
    }
}
