<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $profileService)
    {
    }

    public function show(Request $request): JsonResponse
    {
        return ApiResponse::success(new UserResource($request->user()));
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->profileService->updateProfile($request->user(), $request->validated());

        return ApiResponse::success(new UserResource($user), 'Profile updated successfully.');
    }

    public function destroy(Request $request): JsonResponse
    {
        $this->profileService->deleteAccount($request->user());
        return ApiResponse::success(null, 'Your account has been scheduled for deletion.');
    }

    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $this->profileService->updateAvatar($request->user(), $request->file('avatar'));
        return ApiResponse::success(new UserResource($user), 'Avatar updated successfully.');
    }

    public function export(Request $request): JsonResponse
    {
        $this->profileService->exportProfile($request->user());
        return ApiResponse::success(null, 'Your profile export has been requested. You will receive an email shortly.');
    }
}
