<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResendVerificationRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\VerifyEmailRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated());
        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::success([
            'user' => new UserResource($user),
            'token' => $token,
        ], 'User registered successfully', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login($request->validated());
        } catch (\App\Exceptions\EmailNotVerifiedException $e) {
            return ApiResponse::error($e->getMessage(), 403, ['email' => $e->getEmail()], 'EMAIL_UNVERIFIED');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return ApiResponse::error($e->getMessage(), 403);
        } catch (\InvalidArgumentException $e) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => [$e->getMessage()],
            ]);
        }

        return ApiResponse::success([
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
        ], 'Login successful');
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return ApiResponse::success(null, 'Logged out successfully.');
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $this->authService->forgotPassword($request->validated('email'));
        return ApiResponse::success(null, 'Password reset link sent.');
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $success = $this->authService->resetPassword($request->validated());

        if (!$success) {
            return ApiResponse::error('Invalid token or email.', 400, null, 'INVALID_TOKEN');
        }

        return ApiResponse::success(null, 'Password has been reset successfully.');
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(new UserResource($request->user()));
    }

    public function googleRedirect(): JsonResponse
    {
        $url = Socialite::driver('google')->stateless()->redirect()->getTargetUrl();
        return ApiResponse::success(['redirect_url' => $url]);
    }

    public function googleCallback(): JsonResponse
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            $result = $this->authService->handleGoogleCallback($googleUser);

            if (!$result) {
                return ApiResponse::error('Failed to authenticate with Google.', 401, null, 'UNAUTHENTICATED');
            }

            return ApiResponse::success([
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ], 'Logged in successfully with Google.');

        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), 500, null, 'SERVER_ERROR');
        }
    }

    public function verifyEmail(VerifyEmailRequest $request): JsonResponse
    {
        $success = $this->authService->verifyEmail(
            $request->validated('email'),
            $request->validated('verification_code')
        );

        if (!$success) {
            return ApiResponse::error('Invalid or expired verification code.', 400, null, 'INVALID_CODE');
        }

        return ApiResponse::success(null, 'Email verified successfully.');
    }

    public function resendVerification(ResendVerificationRequest $request): JsonResponse
    {
        $this->authService->resendVerification($request->validated('email'));
        return ApiResponse::success(null, 'Verification code sent.');
    }
}
