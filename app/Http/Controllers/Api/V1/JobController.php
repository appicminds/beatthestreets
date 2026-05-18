<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobApplyRequest;
use App\Http\Resources\JobApplicationResource;
use App\Http\Resources\JobResource;
use App\Models\JobApplication;
use App\Services\Job\JobService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function __construct(private JobService $jobService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $jobs = $this->jobService->paginate($request);

        if ($user = $request->user()) {
            $appliedIds = JobApplication::whereIn('job_id', $jobs->pluck('id'))
                ->where('user_id', $user->id)
                ->pluck('job_id')
                ->flip();

            $jobs->getCollection()->transform(function ($job) use ($appliedIds) {
                $job->setAttribute('is_applied', $appliedIds->has($job->id));
                return $job;
            });
        }

        return ApiResponse::success(JobResource::collection($jobs), 'Jobs fetched');
    }

    public function show(string $slug): JsonResponse
    {
        $job = $this->jobService->findBySlug($slug);
        return ApiResponse::success(new JobResource($job));
    }

    public function apply(JobApplyRequest $request, string $slug): JsonResponse
    {
        $application = $this->jobService->apply($slug, $request->validated());
        return ApiResponse::success(new JobApplicationResource($application), 'Application submitted successfully', 201);
    }

    public function myApplications(Request $request): JsonResponse
    {
        $applications = $this->jobService->myApplications($request, $request->user()->id);
        return ApiResponse::success(JobApplicationResource::collection($applications), 'Applications fetched');
    }

    public function showApplication(int $id): JsonResponse
    {
        $application = JobApplication::where('user_id', request()->user()->id)
            ->with('job.department:id,name')
            ->findOrFail($id);
        return ApiResponse::success(new JobApplicationResource($application));
    }
}

