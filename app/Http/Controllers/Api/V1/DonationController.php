<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\DonationCheckoutRequest;
use App\Http\Resources\DonationResource;
use App\Http\Resources\DonationTierResource;
use App\Services\Donation\DonationService;
use App\Services\Stripe\StripeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;

class DonationController extends Controller
{
    public function __construct(
        private DonationService $donations,
        private StripeService $stripe,
    ) {
    }

    /**
     * GET /api/v1/donations/tiers
     * Returns active donation tiers ordered by `order`.
     */
    public function tiers(): JsonResponse
    {
        $tiers = $this->donations->getTiers();
        return ApiResponse::success(DonationTierResource::collection($tiers), 'Donation tiers fetched');
    }

    /**
     * POST /api/v1/donations/checkout
     * Creates a Stripe Checkout session and returns the redirect URL.
     */
    public function checkout(DonationCheckoutRequest $request): JsonResponse
    {
        try {
            $result = $this->donations->createCheckout($request->validated(), $request->user());
            return ApiResponse::success($result, 'Checkout session created', 201);
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($e->getMessage(), 422, null, 'VALIDATION_ERROR');
        } catch (\Throwable $e) {
            return ApiResponse::error('Failed to create checkout session.', 500, null, 'THIRD_PARTY_ERROR');
        }
    }

    /**
     * POST /api/v1/donations/webhook
     * Stripe webhook — CSRF exempt, raw body required.
     */
    public function webhook(Request $request): Response
    {
        $payload = $request->getContent();
        $sig = $request->header('Stripe-Signature', '');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = $this->stripe->constructWebhookEvent($payload, $sig, $secret);
            $this->donations->handleWebhook($event);
        } catch (SignatureVerificationException) {
            return response('Invalid signature', 400);
        } catch (\Throwable $e) {
            $this->donations->notifyWebhookFailed($e);
            return response('Webhook error', 500);
        }

        return response('OK', 200);
    }

    /**
     * GET /api/v1/donations/history
     * Returns the authenticated user's donation history.
     */
    public function history(Request $request): JsonResponse
    {
        $donations = $this->donations->getUserHistory($request->user());
        return ApiResponse::success(DonationResource::collection($donations), 'Donation history fetched');
    }
}
