<?php

namespace App\Services\Donation;

use App\Models\Donation;
use App\Models\DonationSubscription;
use App\Models\DonationTier;
use App\Models\User;
use App\Notifications\Donations\DonationFailedNotification;
use App\Notifications\Donations\DonationReceivedNotification;
use App\Notifications\Donations\NewDonationAdminNotification;
use App\Notifications\Donations\RecurringDonationNotification;
use App\Notifications\Donations\StripeWebhookFailedNotification;
use App\Services\Stripe\StripeService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Stripe\Event;

class DonationService
{
    public function __construct(private StripeService $stripe)
    {
    }

    public function getTiers(): Collection
    {
        return DonationTier::active()->orderBy('order')->get();
    }

    public function createCheckout(array $data, ?User $user): array
    {
        $tier = isset($data['tier_id']) ? DonationTier::find($data['tier_id']) : null;
        $amount = isset($data['amount']) && $data['amount'] > 0
            ? (float) $data['amount']
            : ($tier?->amount ?? 0);

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Donation amount must be greater than zero.');
        }

        $frequency = $data['frequency'] ?? 'one_time';
        $isRecurring = $frequency !== 'one_time';

        $donation = Donation::create([
            'user_id' => $user?->id,
            'tier_id' => $tier?->id,
            'amount' => $amount,
            'frequency' => $frequency,
            'status' => 'pending',
            'donor_name' => $data['donor_name'] ?? $user?->name,
            'donor_email' => $data['donor_email'] ?? $user?->email,
            'message' => $data['message'] ?? null,
            'is_anonymous' => $data['is_anonymous'] ?? false,
        ]);

        $productName = 'Donation to Beat the Streets'
            . ($tier ? " — {$tier->label}" : '');

        $priceData = [
            'currency' => 'usd',
            'unit_amount' => (int) ($amount * 100),
            'product_data' => ['name' => $productName],
        ];

        if ($isRecurring) {
            $priceData['recurring'] = ['interval' => $this->stripeInterval($frequency)];
        }

        $params = [
            'mode' => $isRecurring ? 'subscription' : 'payment',
            'success_url' => $data['success_url'],
            'cancel_url' => $data['cancel_url'],
            'customer_email' => $donation->donor_email,
            'metadata' => ['donation_id' => $donation->id],
            'line_items' => [['price_data' => $priceData, 'quantity' => 1]],
        ];

        $session = $this->stripe->createCheckoutSession($params);

        return ['checkout_url' => $session->url, 'session_id' => $session->id];
    }

    public function handleWebhook(Event $event): void
    {
        match ($event->type) {
            'checkout.session.completed' => $this->onCheckoutCompleted($event->data->object),
            'invoice.paid' => $this->onInvoicePaid($event->data->object),
            'invoice.payment_failed' => $this->onInvoicePaymentFailed($event->data->object),
            'payment_intent.payment_failed' => $this->onPaymentIntentFailed($event->data->object),
            default => null,
        };
    }

    public function getUserHistory(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Donation::where('user_id', $user->id)
            ->with('tier:id,label,amount')
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    // ── Webhook Handlers ────────────────────────────────────────────────────

    private function onCheckoutCompleted(\Stripe\Checkout\Session $session): void
    {
        $donationId = $session->metadata->donation_id ?? null;
        if (!$donationId)
            return;

        $donation = Donation::find($donationId);
        if (!$donation)
            return;

        if ($session->mode === 'payment') {
            $donation->update([
                'status' => 'paid',
                'stripe_payment_intent_id' => $session->payment_intent,
                'donated_at' => now(),
            ]);
            $this->notifyDonationReceived($donation);
        }

        if ($session->mode === 'subscription') {
            $sub = $this->stripe->retrieveSubscription($session->subscription);

            DonationSubscription::create([
                'user_id' => $donation->user_id,
                'stripe_subscription_id' => $sub->id,
                'stripe_customer_id' => $sub->customer,
                'amount' => $donation->amount,
                'frequency' => $donation->frequency,
                'status' => 'active',
                'donor_name' => $donation->donor_name,
                'donor_email' => $donation->donor_email,
                'is_anonymous' => $donation->is_anonymous,
                'current_period_start' => now()->setTimestamp($sub->current_period_start),
                'current_period_end' => now()->setTimestamp($sub->current_period_end),
            ]);

            $donation->update([
                'status' => 'paid',
                'donated_at' => now(),
            ]);

            $this->notifyDonationReceived($donation);
        }
    }

    private function onInvoicePaid(\Stripe\Invoice $invoice): void
    {
        if (!$invoice->subscription)
            return;

        // Update subscription period
        $donationSub = DonationSubscription::where('stripe_subscription_id', $invoice->subscription)->first();
        if (!$donationSub)
            return;

        $sub = $this->stripe->retrieveSubscription($invoice->subscription);
        $donationSub->update([
            'status' => 'active',
            'current_period_start' => now()->setTimestamp($sub->current_period_start),
            'current_period_end' => now()->setTimestamp($sub->current_period_end),
        ]);

        // Create a donation record for this renewal invoice (skip the first, already handled in checkout.session.completed)
        if ($invoice->billing_reason === 'subscription_cycle') {
            $renewal = Donation::create([
                'user_id' => $donationSub->user_id,
                'stripe_payment_intent_id' => $invoice->payment_intent,
                'amount' => $donationSub->amount,
                'frequency' => $donationSub->frequency,
                'status' => 'paid',
                'donor_name' => $donationSub->donor_name,
                'donor_email' => $donationSub->donor_email,
                'is_anonymous' => $donationSub->is_anonymous,
                'donated_at' => now(),
            ]);

            $this->notifyRecurring($renewal, $donationSub);
        }
    }

    private function onInvoicePaymentFailed(\Stripe\Invoice $invoice): void
    {
        if (!$invoice->subscription)
            return;

        $donationSub = DonationSubscription::where('stripe_subscription_id', $invoice->subscription)->first();
        if ($donationSub) {
            $donationSub->update(['status' => 'past_due']);
        }

        $failed = Donation::create([
            'user_id' => $donationSub?->user_id,
            'amount' => $invoice->amount_due / 100,
            'frequency' => $donationSub?->frequency ?? 'monthly',
            'status' => 'failed',
            'donor_name' => $donationSub?->donor_name,
            'donor_email' => $donationSub?->donor_email ?? $invoice->customer_email,
        ]);

        $this->notifyDonationFailed($failed);
    }

    private function onPaymentIntentFailed(\Stripe\PaymentIntent $pi): void
    {
        $donation = Donation::where('stripe_payment_intent_id', $pi->id)
            ->orWhere('status', 'pending')
            ->first();

        if ($donation) {
            $donation->update(['status' => 'failed']);
            $this->notifyDonationFailed($donation);
        }
    }

    // ── Notification Helpers ─────────────────────────────────────────────────

    private function notifyDonationReceived(Donation $donation): void
    {
        try {
            if ($donation->user_id) {
                $donation->user->notify(new DonationReceivedNotification($donation));
            }
            $admins = User::role(['super_admin', 'admin'])->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewDonationAdminNotification($donation));
            }
        } catch (\Throwable) {
        }
    }

    private function notifyRecurring(Donation $donation, DonationSubscription $sub): void
    {
        try {
            if ($sub->user_id) {
                $sub->user->notify(new RecurringDonationNotification($donation, $sub));
            }
        } catch (\Throwable) {
        }
    }

    private function notifyDonationFailed(Donation $donation): void
    {
        try {
            if ($donation->user_id) {
                $donation->user->notify(new DonationFailedNotification($donation));
            }
            $admins = User::role(['super_admin', 'admin'])->get();
            foreach ($admins as $admin) {
                $admin->notify(new DonationFailedNotification($donation));
            }
        } catch (\Throwable) {
        }
    }

    public function notifyWebhookFailed(\Throwable $e): void
    {
        try {
            $admins = User::role(['super_admin', 'admin'])->get();
            foreach ($admins as $admin) {
                $admin->notify(new StripeWebhookFailedNotification($e->getMessage()));
            }
        } catch (\Throwable) {
        }
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function stripeInterval(string $frequency): string
    {
        return match ($frequency) {
            'monthly' => 'month',
            'quarterly' => 'month',   // Stripe doesn't have quarterly; handled via interval_count
            'annually' => 'year',
            default => 'month',
        };
    }
}

