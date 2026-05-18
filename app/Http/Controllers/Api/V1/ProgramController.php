<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProgramResource;
use App\Services\Program\ProgramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function __construct(private ProgramService $programs)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $programs = $this->programs->paginate($request);
        return ApiResponse::success(ProgramResource::collection($programs), 'Programs fetched');
    }

    public function show(string $slug): JsonResponse
    {
        $program = $this->programs->findBySlug($slug);
        return ApiResponse::success(new ProgramResource($program));
    }
}
